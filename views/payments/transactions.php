<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= trans("transaction_list") ?></title>
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .table-container {
            background-color: #fff;
            padding: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= trans("transaction_list") ?></h1>
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th><?= trans("num_demand") ?></th>
                        <th>IBAN</th>
                        <th><?= trans("beneficiary_name") ?></th>
                        <th><?= trans("payment_amount") ?></th>
                        <th>End to end id</th>
                        <th><?= trans("client_reference") ?></th>
                        <th>Label</th>
                        <th><?= trans("date_reelle_paiement") ?></th>
                        <th><?= trans("statut") ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?= $transaction['end_to_end_id'] ?></td>
                            <td><?= $transaction['beneficiary']['iban'] ?></td>
                            <td><?= !isset($transaction['beneficiary']['company_name']) ? $transaction['beneficiary']['first_name'] . " " . $transaction['beneficiary']['last_name'] : $transaction['beneficiary']['company_name'] ?></td>
                            <td><?= $transaction['amount'] ?></td>
                            <td><?= $transaction['end_to_end_id'] ?></td>
                            <td><?= $transaction['client_reference'] ?></td>
                            <td><?= $transaction['label'] ?></td>
                            <td><?= $created_at ?></td>
                            <td><?= $status ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a class="btn btn-primary" href="<?php echo site_url('payments') ?>"><?php echo trans('back'); ?></a>
        </div>
    </div>
</body>
</html>