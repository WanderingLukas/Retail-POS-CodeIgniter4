<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Products extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // Display all products
    public function index()
    {
        $data['products'] = $this->productModel
            ->where('is_active', 1)
            ->findAll();

        return view('products/index', $data);
    }

    // Display add product form
    public function new()
    {
        return view('products/new');
    }

    // Save new product
   
public function create()
{
    $rules = [
        'name' => 'required|max_length[100]',
        'price' => 'required|numeric|greater_than_equal_to[0]',
        'stock_quantity' => 'required|integer|greater_than_equal_to[0]',
        'category' => 'required|in_list[Beverages,Food & Snacks,Personal Care,Household,Others]',
        'image' => [
            'rules' => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]',
            'errors' => [
                'max_size' => 'Image must not exceed 2 MB.',
                'is_image' => 'Please upload a valid image.',
                'mime_in' => 'Only JPG, PNG, and WebP images are allowed.'
            ]
        ]
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

        $data = [
            'name' => $this->request->getPost('name'),
            'category' => $this->request->getPost('category'),
            'price' => $this->request->getPost('price'),
            'stock_quantity' => $this->request->getPost('stock_quantity'),
            'created_at' => date('Y-m-d H:i:s')
        ];

    $image = $this->request->getFile('image');
    $uploadedPath = null;

    if ($image && $image->isValid() && !$image->hasMoved()) {
        $uploadPath = FCPATH . 'uploads/products/';

        if (!is_dir($uploadPath) && !mkdir($uploadPath, 0755, true)) {
            return redirect()->back()->withInput()
                ->with('errors', ['image' => 'Upload directory could not be created.']);
        }

        $newName = $image->getRandomName();
        $image->move($uploadPath, $newName);

        $data['image'] = $newName;
        $uploadedPath = $uploadPath . $newName;
    }

    try {
        if ($this->productModel->insert($data) === false) {
            throw new \RuntimeException('Product could not be saved.');
        }
    } catch (\Throwable $e) {
        if ($uploadedPath && is_file($uploadedPath)) {
            unlink($uploadedPath);
        }

        log_message('error', 'Product creation failed: ' . $e->getMessage());

        return redirect()->back()->withInput()
            ->with('errors', ['database' => 'Unable to save product.']);
    }

    return redirect()->to(site_url('products'))
        ->with('success', 'Product added successfully!');
}

    // Display edit product form
    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('products/edit', ['product' => $product]);
    }

    // Update product
   
public function update($id)
{
    $product = $this->productModel->find($id);

    if (!$product) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $rules = [
        'name' => 'required|max_length[100]',
        'price' => 'required|numeric|greater_than_equal_to[0]',
        'stock_quantity' => 'required|integer|greater_than_equal_to[0]',
        'image' => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]',
        'category' => 'required|in_list[Beverages,Food & Snacks,Personal Care,Household,Others]'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

        $data = [
            'name' => $this->request->getPost('name'),
            'category' => $this->request->getPost('category'),
            'price' => $this->request->getPost('price'),
            'stock_quantity' => $this->request->getPost('stock_quantity')
        ];

    $image = $this->request->getFile('image');
    $uploadedPath = null;

    if ($image && $image->isValid() && !$image->hasMoved()) {
        $uploadPath = FCPATH . 'uploads/products/';

        if (!is_dir($uploadPath) && !mkdir($uploadPath, 0755, true)) {
            return redirect()->back()->withInput()
                ->with('errors', ['image' => 'Upload directory could not be created.']);
        }

        $newName = $image->getRandomName();
        $image->move($uploadPath, $newName);

        $data['image'] = $newName;
        $uploadedPath = $uploadPath . $newName;
    }

    try {
        if ($this->productModel->update($id, $data) === false) {
            throw new \RuntimeException('Product could not be updated.');
        }
    } catch (\Throwable $e) {
        if ($uploadedPath && is_file($uploadedPath)) {
            unlink($uploadedPath);
        }

        log_message('error', 'Product update failed: ' . $e->getMessage());

        return redirect()->back()->withInput()
            ->with('errors', ['database' => 'Unable to update product.']);
    }

    return redirect()->to(site_url('products'))
        ->with('success', 'Product updated successfully!');
}


    // Delete product - archive product instead of permanently deleting it according to the new requirement
    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->productModel->update($id, [
            'is_active' => 0
        ]);

        return redirect()->to(site_url('products'))
            ->with('success', 'Product archived successfully!');
    }


    // Restore an archived product
    public function restore($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->productModel->update($id, [
            'is_active' => 1
        ]);

        return redirect()->to(site_url('products/archived'))
            ->with('success', 'Product restored successfully!');
    }

    // Display archived products
    public function archived()
    {
        $data['products'] = $this->productModel
            ->where('is_active', 0)
            ->findAll();

        return view('products/archived', $data);
    }


    // Display printable inventory report
    public function report()
    {
        $products = $this->productModel
            ->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();

        $totalStock = 0;
        $totalInventoryValue = 0;

        foreach ($products as $product) {
            $quantity = (int) $product['stock_quantity'];
            $price = (float) $product['price'];

            $totalStock += $quantity;
            $totalInventoryValue += $quantity * $price;
        }

        return view('products/report', [
            'products' => $products,
            'totalProducts' => count($products),
            'totalStock' => $totalStock,
            'totalInventoryValue' => $totalInventoryValue
        ]);
    }


}
