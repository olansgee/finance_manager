<?php
class Admin extends Controller {
    public function __construct(){
        if(!isLoggedIn() || $_SESSION['user_role'] !== 'admin'){
            redirect('pages/index');
        }

        $this->safeKeepingModel = $this->model('SafeKeeping');
        $this->userModel = $this->model('User');
    }

    public function index(){
        $users = $this->safeKeepingModel->getUsersWithBalances();
        $pendingRequests = $this->safeKeepingModel->getPendingWithdrawalRequests();

        $data = [
            'users' => $users,
            'pendingRequests' => $pendingRequests
        ];

        $this->view('admin/index', $data);
    }

    public function deposit(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'account_id' => trim($_POST['account_id']),
                'amount' => trim($_POST['amount']),
                'account_id_err' => '',
                'amount_err' => ''
            ];

            // Validate amount
            if(empty($data['amount']) || !is_numeric($data['amount']) || $data['amount'] <= 0){
                $data['amount_err'] = 'Please enter a valid amount';
            }

            if(empty($data['account_id_err']) && empty($data['amount_err'])){
                if($this->safeKeepingModel->deposit($data['account_id'], $data['amount'])){
                    flash('deposit_success', 'Deposit made successfully');
                    redirect('admin/index');
                } else {
                    die('Something went wrong with the deposit');
                }
            } else {
                // This part is tricky, how to show errors on the main page?
                // For now, let's just redirect with a generic error message.
                flash('deposit_fail', 'Invalid deposit data', 'alert alert-danger');
                redirect('admin/index');
            }
        } else {
            redirect('admin/index');
        }
    }

    public function approve($requestId){
        $request = $this->safeKeepingModel->getWithdrawalRequestById($requestId);
        if(!$request || $request->status !== 'pending'){
            redirect('admin/index');
        }

        if($this->safeKeepingModel->approveWithdrawal($requestId, $request->account_id, $request->amount)){
            flash('request_success', 'Withdrawal request approved');
            redirect('admin/index');
        } else {
            die('Something went wrong with the approval');
        }
    }

    public function reject($requestId){
       if($this->safeKeepingModel->rejectWithdrawal($requestId)){
           flash('request_success', 'Withdrawal request rejected', 'alert alert-warning');
           redirect('admin/index');
       } else {
           die('Something went wrong with the rejection');
       }
    }
}
