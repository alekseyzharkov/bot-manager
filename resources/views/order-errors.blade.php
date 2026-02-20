<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Order error jobs display</title>

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="antialiased">
<div class="">
    <form>
        ID заказа: <input type="text" name="order_id" value="{{ request()->get('order_id') }}">
        <input type="checkbox" name="only_errors" value="1"
        @if (request()->get('only_errors'))
            checked
            @endif
        > только задачи с ошибками
        <button type="submit">показать</button>
    </form>
</div>
<h4>Order</h4>
@dump($order)
<h4>Uncompleted jobs</h4>
@dump($result)
<h4>Completed jobs</h4>
@dump($completed_result)
</body>
</html>
