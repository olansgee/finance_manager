<?php require APPROOT . '/views/inc/header.php'; ?>

<?php flash('request_success'); ?>

<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Your SafeKeeping Balance</div>
            <div class="card-body">
                <h4 class="card-title">NGN <?php echo number_format($data['account']->balance, 2); ?></h4>
                <p class="card-text">This is your current available balance.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-body">
            <h5>Request a Withdrawal</h5>
            <form action="<?php echo URLROOT; ?>/dashboard/withdraw" method="post">
                <div class="form-group mb-3">
                    <label for="amount">Amount (NGN):</label>
                    <input type="number" step="0.01" name="amount" class="form-control <?php echo (!empty($data['amount_err'])) ? 'is-invalid' : ''; ?>">
                    <span class="invalid-feedback"><?php echo $data['amount_err']; ?></span>
                </div>
                <?php
                    $hasPending = false;
                    foreach($data['requests'] as $request){
                        if($request->status == 'pending'){
                            $hasPending = true;
                            break;
                        }
                    }
                ?>
                <?php if($data['account']->balance > 0 && !$hasPending) : ?>
                    <input type="submit" class="btn btn-primary" value="Submit Request">
                <?php else: ?>
                    <p class="text-danger">
                        <?php if($hasPending) { echo 'You have a pending request.'; } else { echo 'Your balance is too low to make a withdrawal.'; } ?>
                    </p>
                    <input type="submit" class="btn btn-primary" value="Submit Request" disabled>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <h4>Withdrawal Request History</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount (NGN)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($data['requests'])) : ?>
                    <?php foreach($data['requests'] as $request) : ?>
                        <tr>
                            <td><?php echo $request->created_at; ?></td>
                            <td><?php echo number_format($request->amount, 2); ?></td>
                            <td>
                                <span class="badge
                                    <?php if($request->status == 'approved') echo 'bg-success';
                                          elseif($request->status == 'pending') echo 'bg-warning text-dark';
                                          else echo 'bg-danger';
                                    ?>">
                                    <?php echo ucfirst($request->status); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="3" class="text-center">You have not made any withdrawal requests.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <h4>Transaction Ledger</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Amount (NGN)</th>
                </tr>
            </thead>
            <tbody>
                 <?php if(!empty($data['transactions'])) : ?>
                    <?php foreach($data['transactions'] as $transaction) : ?>
                        <tr>
                            <td><?php echo $transaction->created_at; ?></td>
                            <td>
                                <span class="badge <?php echo ($transaction->type == 'deposit') ? 'bg-success' : 'bg-info'; ?>">
                                    <?php echo ucfirst($transaction->type); ?>
                                </span>
                            </td>
                            <td><?php echo number_format($transaction->amount, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="3" class="text-center">You have no transactions yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<?php require APPROOT . '/views/inc/footer.php'; ?>
