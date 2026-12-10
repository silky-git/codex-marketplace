<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link  href="/styles/output.css" rel="stylesheet"/>
    <title>Tailwind Starter</title>
</head>
<body class="bg-gray-800">
<div class="text-center mt-12">
    <table class="table-fixed">
        <thead>
        <tr>
            <th>item_name</th>
            <th>item_quantity</th>
            <th>re-order-level</th>
        </tr>
        </thead>
        <tbody>

        @foreach(collect($items) as $item)
            <tr>
                <td>{{$item->item_name}}</td>
                <td>{{$item->item_quantity}}</td>
                <td>{{$item->reorder_level}}</td>
            </tr>
        @endforeach

        </tbody>
    </table>
</div>
</body>
</html>
