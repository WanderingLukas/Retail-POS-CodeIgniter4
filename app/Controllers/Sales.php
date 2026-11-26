<?php

namespace App\Controllers;

use App\Models\SaleModel;
use App\Models\ProductModel;
use App\Models\CustomerModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sales extends BaseController
{
    protected $saleModel;
    protected $productModel;
    protected $customerModel;

    public function __construct()
    {
        $this->saleModel = new SaleModel();
        $this->productModel = new ProductModel();
        $this->customerModel = new CustomerModel();
    }

    // Display the checkout form
    public function new()
    {
        return view('sales/new', [
            'products' => $this->productModel
                ->where('is_active', 1)
                ->findAll(),
            'customers' => $this->customerModel
                ->where('is_active', 1)
                ->findAll()
        ]);
    }

    // Record a sale and deduct inventory
    public function create()
    {
        $rules = [
            'product_id' => 'required|is_natural_no_zero',
            'customer_id' => 'permit_empty|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $productId = (int) $this->request->getPost('product_id');
        $quantity = (int) $this->request->getPost('quantity');

        $customerInput = $this->request->getPost('customer_id');
        $customerId = ($customerInput === null || $customerInput === '')
            ? null
            : (int) $customerInput;

        // Note: Match this key to your login session.
        $staffId = session()->get('user_id');

        if (!$staffId) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in again.');
        }

        
        // Verify that the selected customer exists and is active
        if ($customerId !== null) {
            $customer = $this->customerModel->find($customerId);

            if (!$customer || (int) $customer['is_active'] !== 1) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Selected customer is inactive or does not exist.');
            }
        }


        $db = \Config\Database::connect();

        // Both operations must succeed together
        $db->transBegin();

        try {
            // Lock the product row while processing the sale
            $product = $db->query(
                'SELECT id, price, stock_quantity, is_active
                 FROM products WHERE id = ? FOR UPDATE',
                [$productId]
            )->getRowArray();

            if (!$product || (int) $product['is_active'] !== 1) {
                throw new \RuntimeException(
                    'Product does not exist or is archived.'
                );
            }

            if ($quantity > (int) $product['stock_quantity']) {
                throw new \RuntimeException(
                    'Insufficient stock. Available: ' .
                    $product['stock_quantity']
                );
            }

            // Calculate total on the server
            $total = round((float) $product['price'] * $quantity, 2);

            // Save the sale
            $inserted = $db->table('sales')->insert([
                'product_id' => $productId,
                'customer_id' => $customerId,
                'sold_by' => (int) $staffId,
                'quantity' => $quantity,
                'total_price' => number_format($total, 2, '.', ''),
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if (!$inserted) {
                throw new \RuntimeException('Could not record sale.');
            }

            // Deduct the purchased quantity
            $updated = $db->table('products')
                ->where('id', $productId)
                ->update([
                    'stock_quantity' =>
                        (int) $product['stock_quantity'] - $quantity
                ]);

            if (!$updated) {
                throw new \RuntimeException('Could not update stock.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed.');
            }

            $db->transCommit();

            return redirect()->to(site_url('sales'))
                ->with('success', 'Sale recorded successfully!');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Sale failed: ' . $e->getMessage());

            $message = $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Unable to complete the sale. Please try again.';

            return redirect()->back()->withInput()
                ->with('error', $message);
        }
    }

    // Display sales history
    public function index()
    {
        $sales = $this->saleModel
            ->select('sales.*, products.name AS product_name,
                      customers.full_name AS customer_name,
                      users.full_name AS staff_name')
            ->join('products', 'products.id = sales.product_id')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->join('users', 'users.id = sales.sold_by')
            ->orderBy('sales.created_at', 'DESC')
            ->findAll();

        return view('sales/index', ['sales' => $sales]);
    }


    // Display a printable receipt for one transaction
    public function receipt($id)
    {
        $sale = $this->saleModel
            ->select('sales.*, products.name AS product_name,
                      customers.full_name AS customer_name,
                      users.full_name AS staff_name')
            ->join('products', 'products.id = sales.product_id')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->join('users', 'users.id = sales.sold_by')
            ->where('sales.id', $id)
            ->first();

        if (!$sale) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('sales/receipt', ['sale' => $sale]);
    }



    // Display printable sales report
    public function report()
    {
        $sales = $this->saleModel
            ->select('sales.*, products.name AS product_name,
                      customers.full_name AS customer_name,
                      users.full_name AS staff_name')
            ->join('products', 'products.id = sales.product_id')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->join('users', 'users.id = sales.sold_by')
            ->orderBy('sales.created_at', 'DESC')
            ->findAll();

        $totalRevenue = 0;

        foreach ($sales as $sale) {
            $totalRevenue += (float) $sale['total_price'];
        }

        return view('sales/report', [
            'sales' => $sales,
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => count($sales)
        ]);
    }


}
