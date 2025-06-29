<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <title>{{ config('app.name') }}</title>
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-warning text-dark text-center">
                        <h4 class="mb-0">{{ config('app.name') }}</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Hello {{ $last_name }} {{ $first_name }}</h5>
                        
                        <div class="alert alert-warning" role="alert">
                            <strong>Transaction Summary</strong>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="bg-light">Debit Amount:</th>
                                        <td>$@convert($amount)</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">A/C Number:</th>
                                        <td>{{ substr($account_number, 0, 5) }}xxxx</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Account Name:</th>
                                        <td>{{ $last_name }} {{ $first_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Reference Number:</th>
                                        <td>{{ $transaction_id }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light" colspan="2"></th>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Receiver A/C Number:</th>
                                        <td>{{ substr($acct_number, 0, 5) }}xxxx</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Recipient Name:</th>
                                        <td>{{ $rep_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Bank Name:</th>
                                        <td>{{ $bank_name }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <p class="mb-1">Thanks,</p>
                            <p class="font-weight-bold">{{ config('app.name') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
