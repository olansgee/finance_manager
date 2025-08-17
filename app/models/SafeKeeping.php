<?php
class SafeKeeping extends Model {
    public function __construct(){
        parent::__construct();
    }

    // After a user registers, create a safekeeping account for them
    public function createAccount($userId){
        $this->db->query('INSERT INTO safekeeping_accounts (user_id) VALUES (:user_id)');
        $this->db->bind(':user_id', $userId);
        return $this->db->execute();
    }

    // Get all users with their safekeeping balance
    public function getUsersWithBalances(){
        $this->db->query('
            SELECT
                u.id as userId,
                u.fullname,
                u.email,
                sa.id as accountId,
                sa.balance
            FROM users u
            LEFT JOIN safekeeping_accounts sa ON u.id = sa.user_id
            WHERE u.role = "user"
            ORDER BY u.fullname ASC
        ');
        return $this->db->resultSet();
    }

    // Process a deposit for a user
    public function deposit($accountId, $amount){
        // Start transaction
        try {
            $this->db->query('BEGIN');

            // Update balance
            $this->db->query('UPDATE safekeeping_accounts SET balance = balance + :amount WHERE id = :account_id');
            $this->db->bind(':amount', $amount);
            $this->db->bind(':account_id', $accountId);
            $this->db->execute();

            // Create transaction record
            $this->db->query('INSERT INTO safekeeping_transactions (account_id, type, amount) VALUES (:account_id, "deposit", :amount)');
            $this->db->bind(':account_id', $accountId);
            $this->db->bind(':amount', $amount);
            $this->db->execute();

            $this->db->query('COMMIT');
            return true;
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Get all pending withdrawal requests
    public function getPendingWithdrawalRequests(){
        $this->db->query('
            SELECT
                wr.id as requestId,
                wr.amount,
                wr.created_at,
                u.fullname,
                u.email
            FROM withdrawal_requests wr
            JOIN safekeeping_accounts sa ON wr.account_id = sa.id
            JOIN users u ON sa.user_id = u.id
            WHERE wr.status = "pending"
            ORDER BY wr.created_at ASC
        ');
        return $this->db->resultSet();
    }

    // Get a single withdrawal request
    public function getWithdrawalRequestById($requestId){
        $this->db->query('SELECT * FROM withdrawal_requests WHERE id = :request_id');
        $this->db->bind(':request_id', $requestId);
        return $this->db->single();
    }

    // Approve a withdrawal request
    public function approveWithdrawal($requestId, $accountId, $amount){
         // Start transaction
        try {
            $this->db->query('BEGIN');

            // 1. Subtract amount from balance
            $this->db->query('UPDATE safekeeping_accounts SET balance = balance - :amount WHERE id = :account_id');
            $this->db->bind(':amount', $amount);
            $this->db->bind(':account_id', $accountId);
            $this->db->execute();

            // 2. Update request status to 'approved'
            $this->db->query('UPDATE withdrawal_requests SET status = "approved" WHERE id = :request_id');
            $this->db->bind(':request_id', $requestId);
            $this->db->execute();

            // 3. Create transaction record
            $this->db->query('INSERT INTO safekeeping_transactions (account_id, request_id, type, amount) VALUES (:account_id, :request_id, "withdrawal", :amount)');
            $this->db->bind(':account_id', $accountId);
            $this->db->bind(':request_id', $requestId);
            $this->db->bind(':amount', $amount);
            $this->db->execute();

            $this->db->query('COMMIT');
            return true;
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Reject a withdrawal request
    public function rejectWithdrawal($requestId){
        $this->db->query('UPDATE withdrawal_requests SET status = "rejected" WHERE id = :request_id');
        $this->db->bind(':request_id', $requestId);
        return $this->db->execute();
    }

    // --- User-facing methods ---

    // Get a user's safekeeping account by their user ID
    public function getAccountByUserId($userId){
        $this->db->query('SELECT * FROM safekeeping_accounts WHERE user_id = :user_id');
        $this->db->bind(':user_id', $userId);
        return $this->db->single();
    }

    // Get all transactions for a given account
    public function getTransactionsByAccountId($accountId){
        $this->db->query('
            SELECT * FROM safekeeping_transactions
            WHERE account_id = :account_id
            ORDER BY created_at DESC
        ');
        $this->db->bind(':account_id', $accountId);
        return $this->db->resultSet();
    }

    // Get all withdrawal requests for a given account
    public function getWithdrawalRequestsByAccountId($accountId){
        $this->db->query('
            SELECT * FROM withdrawal_requests
            WHERE account_id = :account_id
            ORDER BY created_at DESC
        ');
        $this->db->bind(':account_id', $accountId);
        return $this->db->resultSet();
    }

    // Create a new withdrawal request
    public function requestWithdrawal($accountId, $amount){
        $this->db->query('INSERT INTO withdrawal_requests (account_id, amount) VALUES (:account_id, :amount)');
        $this->db->bind(':account_id', $accountId);
        $this->db->bind(':amount', $amount);
        return $this->db->execute();
    }
}
