<?php 
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
	public function before(RequestInterface $request, $arguments = null)
	{
		
		$router = service('router');
        $controller = $router->controllerName();
        $method = $router->methodName();	
		
		if (!session()->get('logged_in')) {
			return redirect()->to('user/login'); // Redirect to login page
		}

		// an admin may have disabled (or someone deleted) the account since this session logged in
		$user = model(\App\Models\UserModel::class)->find((int) session()->get('user_id'));
		if (!$user || $user['deleted']) {
			session()->destroy();
			return redirect()->to('user/login');
		}
		
		if(strstr($method,'admin')){
			if(session()->get('role') != 'admin'){
				return redirect()->to('user/login'); // Redirect to login page
			}
		}
	}

	public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
	{
		// Do nothing after the request
	}
}