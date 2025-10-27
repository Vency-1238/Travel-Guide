<?php
namespace Controllers;

use Core\Request;
use Core\Response;
use Models\Package;

class PackageController {
    
    public function index(Request $request) {
        $search = $request->getParam('search');
        $packageModel = new Package();
        $packages = $packageModel->getAll($search);
        
        Response::success($packages);
    }
    
    public function featured(Request $request) {
        $packageModel = new Package();
        $packages = $packageModel->getFeatured();
        
        Response::success($packages);
    }
    
    public function show(Request $request, $params) {
        $id = $params['id'] ?? null;
        
        if (!$id) {
            Response::error('Package ID is required', 400);
        }
        
        $packageModel = new Package();
        $package = $packageModel->getById($id);
        
        if (!$package) {
            Response::notFound('Package not found');
        }
        
        Response::success($package);
    }
}
