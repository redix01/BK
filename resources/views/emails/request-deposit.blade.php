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
                    <div class="card-header bg-secondary text-white text-center">
                        <h4 class="mb-0">{{ config('app.name') }}</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Hello {{ $data['card']->user->first_name.' '.$data['card']->user->last_name }}</h5>
                        
                        <div class="alert alert-secondary" role="alert">
                            <strong>You Requested For Debit Card</strong>
                        </div>

                        <h6 class="font-weight-bold">Card Information</h6>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="bg-light">Nick Name:</th>
                                        <td>{{ $data['card']->nickname }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Card Type:</th>
                                        <td>{{ $data['card']->card_type }}</td>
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
