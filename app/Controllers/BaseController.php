<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;
    protected $session;
    /** @var \App\Models\UserModel|null */
    protected $userModel;
    /** Current logged in user record or null */
    protected $currentUser = null;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = service('session');

        // Initialize session and, if available, load current user for global access
        $this->session = service('session');

        // Lazily instantiate the UserModel so controllers can use $this->currentUser
        $this->userModel = new \App\Models\UserModel();

        $userId = $this->session->get('user_id');
        if ($userId) {
            // Fetch fresh user record each request (keeps data up-to-date)
            $this->currentUser = $this->userModel->find($userId);
        }

        service('renderer')->setVar('currentUser', $this->currentUser);
    }

    /**
     * Helper to render views with currentUser injected automatically.
     * Use this in controllers instead of view() when you want the view to have access
     * to the logged-in user via $currentUser.
     *
     * @param string $view
     * @param array $data
     * @param array $options
     * @return string
     */
    // protected function renderView(string $view, array $data = [], array $options = [])
    // {
    //     $data['currentUser'] = $this->currentUser;
    //     return view($view, $data, $options);
    // }

    /**
     * Convenience getter for current user.
     */
    // protected function getCurrentUser()
    // {
    //     return $this->currentUser;
    // }
}
