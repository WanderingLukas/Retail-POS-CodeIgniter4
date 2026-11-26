<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Customers extends BaseController
{
    
    // Display active customers
    public function index()
    {
        $customerModel = new CustomerModel();

        $data['customers'] = $customerModel
            ->where('is_active', 1)
            ->findAll();

        return view('customers', $data);
    }

public function edit($id)
{
    $customerModel = new CustomerModel();

    $customer = $customerModel->find($id);

    if (!$customer) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('customers/edit', [
        'customer' => $customer
    ]);
}

public function update($id)
{
    $customerModel = new CustomerModel();

    if (!$customerModel->find($id)) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $rules = [
        'full_name' => 'required',
        'email'     => 'required|valid_email'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $customerModel->update($id, [
        'full_name' => $this->request->getPost('full_name'),
        'email'     => $this->request->getPost('email'),
        'phone'     => $this->request->getPost('phone')
    ]);

    return redirect()->to(site_url('customers'))
        ->with('success', 'Customer updated successfully!');
}

    public function new()
{
    return view('customers/new');
}

public function create()
{
    $rules = [
        'full_name' => 'required',
        'email'     => 'required|valid_email'
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $customerModel = new CustomerModel();

    $customerModel->insert([
        'full_name' => $this->request->getPost('full_name'),
        'email'     => $this->request->getPost('email'),
        'phone'     => $this->request->getPost('phone')
    ]);

    return redirect()->to(site_url('customers'))
        ->with('success', 'Customer added successfully!');
}


    // Archive a customer without deleting sales history
    public function archive($id)
    {
        $customerModel = new CustomerModel();

        $customer = $customerModel->find($id);

        if (!$customer) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $customerModel->update($id, [
            'is_active' => 0
        ]);

        return redirect()->to(site_url('customers'))
            ->with('success', 'Customer archived successfully!');
    }

    // Display archived customers
    public function archived()
    {
        $customerModel = new CustomerModel();

        $data['customers'] = $customerModel
            ->where('is_active', 0)
            ->findAll();

        return view('customers/archived', $data);
    }

    // Restore an archived customer
    public function restore($id)
    {
        $customerModel = new CustomerModel();

        $customer = $customerModel->find($id);

        if (!$customer) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $customerModel->update($id, [
            'is_active' => 1
        ]);

        return redirect()->to(site_url('customers/archived'))
            ->with('success', 'Customer restored successfully!');
    }


}