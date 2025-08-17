<?php
class Dashboard extends Controller {
    public function __construct(){
        if(!isLoggedIn()){
            redirect('users/login');
        }
        // Redirect admin users to their own dashboard
        if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'){
            redirect('admin/index');
        }

        $this->safeKeepingModel = $this->model('SafeKeeping');
    }

    public function index(){
        // Get user's safekeeping account
        $account = $this->safeKeepingModel->getAccountByUserId($_SESSION['user_id']);

        $transactions = [];
        $requests = [];
        if($account){
            $transactions = $this->safeKeepingModel->getTransactionsByAccountId($account->id);
            $requests = $this->safeKeepingModel->getWithdrawalRequestsByAccountId($account->id);
        }

        $data = [
            'account' => $account,
            'transactions' => $transactions,
            'requests' => $requests
        ];

        $this->view('dashboard/index', $data);
    }

    public function withdraw(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $account = $this->safeKeepingModel->getAccountByUserId($_SESSION['user_id']);

            $data = [
                'account' => $account,
                'amount' => trim($_POST['amount']),
                'amount_err' => ''
            ];

            // Validate amount
            if(empty($data['amount']) || !is_numeric($data['amount']) || $data['amount'] <= 0){
                $data['amount_err'] = 'Please enter a valid amount';
            }

            // Check if amount is greater than balance
            if($data['amount'] > $account->balance){
                $data['amount_err'] = 'Withdrawal amount cannot be more than your current balance';
            }

            // Check for existing pending requests
            $requests = $this->safeKeepingModel->getWithdrawalRequestsByAccountId($account->id);
            foreach($requests as $request){
                if($request->status == 'pending'){
                    $data['amount_err'] = 'You already have a pending withdrawal request.';
                    break;
                }
            }


            if(empty($data['amount_err'])){
                if($this->safeKeepingModel->requestWithdrawal($account->id, $data['amount'])){
                    flash('request_success', 'Your withdrawal request has been submitted.');
                    redirect('dashboard/index');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Reload the index page with the error
                // The index method will fetch the other data again
                $transactions = $this->safeKeepingModel->getTransactionsByAccountId($account->id);
                $requests = $this->safeKeepingModel->getWithdrawalRequestsByAccountId($account->id);

                $viewData = [
                    'account' => $account,
                    'transactions' => $transactions,
                    'requests' => $requests,
                    'amount_err' => $data['amount_err'] // Pass the error to the view
                ];
                $this->view('dashboard/index', $viewData);
            }
        } else {
            redirect('dashboard/index');
        }
    }
}
