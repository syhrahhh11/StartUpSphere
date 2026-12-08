<?php

namespace App\Controllers;

use App\Models\StartupModel;
use App\Libraries\NotificationService;

class Startup extends BaseController
{
    /* =====================================================
   Display Startup List
   Search + Filter
===================================================== */

public function index()
{
    $startupModel = new StartupModel();

    $userId = session()->get('id');

    $search = $this->request->getGet('search');

    $category = $this->request->getGet('category');

    $status = $this->request->getGet('status');

    $builder = $startupModel
        ->where('user_id', $userId);

    // Search Startup Name
    if(!empty($search))
    {
        $builder->like('startup_name', $search);
    }

    // Filter Category
    if(!empty($category))
    {
        $builder->where('category', $category);
    }

    // Filter Status
    if(!empty($status))
    {
        $builder->where('status', $status);
    }

    $data['startups'] = $builder
        ->orderBy('id','DESC')
        ->findAll();

    $data['search'] = $search;
    $data['category'] = $category;
    $data['status'] = $status;

    /* =====================================
    Get All Categories
    ===================================== */

    $data['categories'] = $startupModel
        ->select('category')
        ->distinct()
        ->findAll();

    return view('startups/index',$data);
    }

    public function view($id)
    {
        $startupModel = new StartupModel();

        $data['startup'] = $startupModel->find($id);

        return view('startups/view', $data);
    }

    /* ==========================================
    Display Edit Startup Form
    ========================================== */

    public function edit($id)
    {
        $startupModel = new StartupModel();

        $data['startup'] = $startupModel->find($id);

        if(!$data['startup'])
        {
            return redirect()->to('/startups')
                ->with('error','Startup not found.');
        }

        return view('startups/edit',$data);
    }

    public function delete($id)
    {
        $startupModel = new StartupModel();

        $startupModel->delete($id);

        return redirect()->to('/startups');
    }

    public function create()
    {
        return view('startups/create');
    }

    /* ==========================================
   Update Startup Information
========================================== */

public function update($id)
{
    $startupModel = new StartupModel();

    $startup = $startupModel->find($id);

    if(!$startup)
    {
        return redirect()->to('/startups');
    }

    // Upload new logo if available
    $logo = $this->request->getFile('startup_logo');

    $logoName = $startup['startup_logo'];

    if($logo && $logo->isValid() && !$logo->hasMoved())
    {
        $logoName = $logo->getRandomName();

        $logo->move('uploads/startups',$logoName);
    }

    // Update database
    $startupModel->update($id,[

        'startup_name'=>$this->request->getPost('startup_name'),

        'startup_logo'=>$logoName,

        'category'=>$this->request->getPost('category'),

        'stage'=>$this->request->getPost('stage'),

        'team_size'=>$this->request->getPost('team_size'),

        'description'=>$this->request->getPost('description')

    ]);

    return redirect()
        ->to('/startups')
        ->with('success','Startup updated successfully.');
    }

    public function store()
    {
    $startupModel = new StartupModel();

    /* =====================================
       Upload Startup Logo
       Save uploaded image into public/uploads/startups
    ====================================== */

    $logo = $this->request->getFile('startup_logo');

    $logoName = null;

    if ($logo && $logo->isValid() && !$logo->hasMoved()) {

        $logoName = $logo->getRandomName();

        $logo->move('uploads/startups', $logoName);

    }

    /* =====================================
       Save Startup Information into Database
    ====================================== */

    $startupModel->save([

        'user_id'      => session()->get('id'),

        'startup_name' => $this->request->getPost('startup_name'),

        'startup_logo' => $logoName,

        'category'     => $this->request->getPost('category'),

        'stage'        => $this->request->getPost('stage'),

        'team_size'    => $this->request->getPost('team_size'),

        'description'  => $this->request->getPost('description'),

        'status'       => 'Pending'

    ]);

    NotificationService::create(

        session()->get('id'),

        'Startup Submitted',

        'Your startup "' .
        $this->request->getPost('startup_name') .
        '" has been submitted successfully and is waiting for admin approval.',

        'success'

    );

    return redirect()
        ->to('/startups')
        ->with('success', 'Startup created successfully!');
    }
}
?>
