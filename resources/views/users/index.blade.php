<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>LIST REVENUE AND REWARD</title>
</head>

<body>
    <div class="container mt-5">
        <div class="mb-4 alert alert-primary">LIST REVENUE AND REWARD</div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Parent ID</th>
                    <th>Pass In Month</th>
                    <th>Total Reward</th>
                    <th>Revenue</th>
                    <th>Children</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->parent_id }}</td>
                        <td>
                            {{ $user->pass_in_month == 1 ? 'Pass' : 'Not pass' }}
                        </td>
                        <td>{{ number_format($user->total_reward) }} vnđ</td>
                        <td>{{ number_format($user->orders->first()->total_revenue ?? 0) }} vnđ</td>
                        <td>
                            @if ($user->children->isNotEmpty())
                                <ul>
                                    @foreach ($user->children as $child)
                                        <li>{{ $child->name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <i>no children</i>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
