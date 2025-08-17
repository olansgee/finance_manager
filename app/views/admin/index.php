<?php require APPROOT . '/views/inc/header.php'; ?>

<?php flash('deposit_success'); ?>
<?php flash('request_success'); ?>
<?php flash('deposit_fail'); ?>

<div class="row">
    <div class="col-md-7">
        <div class="card card-body mb-3">
            <h4>All User Accounts</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Balance (NGN)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['users'] as $user) : ?>
                        <tr>
                            <td><?php echo $user->fullname; ?></td>
                            <td><?php echo $user->email; ?></td>
                            <td><?php echo number_format($user->balance, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card card-body mb-3">
            <h4>Make a Deposit</h4>
            <p>Select a user and enter the amount to deposit.</p>
            <form action="<?php echo URLROOT; ?>/admin/deposit" method="post">
                <div class="form-group mb-3">
                    <label for="account_id">Select User:</label>
                    <select name="account_id" class="form-control">
                        <?php foreach($data['users'] as $user) : ?>
                            <option value="<?php echo $user->accountId; ?>"><?php echo $user->fullname; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label for="amount">Amount (NGN):</label>
                    <input type="number" step="0.01" name="amount" class="form-control">
                </div>
                <input type="submit" class="btn btn-success" value="Deposit">
            </form>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card card-body">
            <h4>Pending Withdrawal Requests</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Amount (NGN)</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($data['pendingRequests'])) : ?>
                        <?php foreach($data['pendingRequests'] as $request) : ?>
                            <tr>
                                <td><?php echo $request->fullname; ?></td>
                                <td><?php echo number_format($request->amount, 2); ?></td>
                                <td><?php echo $request->created_at; ?></td>
                                <td>
                                    <a href="<?php echo URLROOT; ?>/admin/approve/<?php echo $request->requestId; ?>" class="btn btn-sm btn-success">Approve</a>
                                    <a href="<?php echo URLROOT; ?>/admin/reject/<?php echo $request->requestId; ?>" class="btn btn-sm btn-danger">Reject</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" class="text-center">No pending requests at the moment.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php require APPROOT . '/views/inc/footer.php'; ?>
