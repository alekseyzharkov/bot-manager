<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Orders admin</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="antialiased">
<h3>Orders admin</h3>
<div class="">
    <form>
        Order ID: <input type="text" name="order_id">
        <p><input type="radio" name="action" value="cancel">Cancel with reason
        <select name="cancel_reason">
                @foreach(\App\Enums\OrderCancelReason::all() as $cancelReason)
                    <option>{{$cancelReason}}</option>
                @endforeach
            </select>
        </p>
        <p><input type="radio" name="action" value="unpause">Unpause/Continue</p>
        <p><input type="radio" name="action" value="remove_actions">Regenerate jobs</p>
        <p><input type="radio" name="action" value="complete">Complete with quantity <input type="text" name="current_quantity"></p>
        <p><input type="radio" name="action" value="complete_nonrefillable">Stop refilling (completed, refilling orders only)</p>
        <p><input type="radio" name="action" value="pause">Pause with error</p>
        <p><button type="submit">Do selected action</button></p>
    </form>
</div>
</body>
</html>
