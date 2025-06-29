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
                    <div class="card-header bg-danger text-white text-center">
                        <h4 class="mb-0">{{ config('app.name') }}</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Hello {{ $data['deposit']->user->first_name.' '.$data['deposit']->user->last_name }}</h5>
                        
                        <div class="alert alert-danger" role="alert">
                            <strong>Your Deposit Has Been Declined</strong>
                        </div>

                        <h6 class="font-weight-bold">Deposit Details</h6>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="bg-light">Amount:</th>
                                        <td>$@convert($data['deposit']->amount)</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Payment Method:</th>
                                        <td>{{ $data['deposit']->payment_method }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Status:</th>
                                        <td>{!! $data['deposit']->status() !!}</td>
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
