<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Telegram accounts admin</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="antialiased">
<h3>Новый аккаунт</h3>
<div class="">
    <form>
        <input type="hidden" name="add_account" value="1">
        Телефон: <input type="text" name="phone_number">
        пароль: <input type="text" name="password">
        <input type="checkbox" name="purpose" value="first_comments"> для сервиса first comment
        <button type="submit">добавить</button>
    </form>
</div>
@isset($actions)
    <h3>Авторизуемые аккаунты</h3>
    <table>
        @foreach($actions as $action)
            <tr>
                <form>
                    <input type="hidden" name="add_code" value="1">
                    <input type="hidden" name="action_id" value="{{ $action['action']['id'] ?? '' }}">
                    <input type="hidden" name="account_id" value="{{ $action['action']['account']['id'] }}">
                    <td>телефон: {{ $action['action']['account']['phone_number'] }}</td>
                    <td>код: <input type="text" name="authentication_code"
                                    value="{{ $action['action']['authentication_code'] }}"></td>
                    <td>
                        <button type="submit">внести</button>
                    </td>
                </form>
                <form>
                    <input type="hidden" name="cancel_code" value="1">
                    <input type="hidden" name="action_id" value="{{ $action['action']['id'] ?? '' }}">
                    <input type="hidden" name="account_id" value="{{ $action['action']['account']['id'] }}">
                    <td>
                        <button type="submit">отменить</button>
                    </td>
                </form>
            </tr>
        @endforeach
    </table>
@endisset
@isset($accounts)
    <h3>Авторизованные аккаунты</h3>
    <table>
        <tr>
            <th width="200" align="left">c.ID</th>
            <th width="200" align="left">Тип</th>
            <th width="200" align="left">телефон</th>
            <th width="200" align="left">статус</th>
            <th width="200" align="left">статус Андроид</th>
            <th width="200" align="left">назначение</th>
            <th width="200" align="left">дата истечения PR</th>
            <th width="200" align="left"></th>
            <th width="200" align="left"></th>
        </tr>
        @foreach($accounts as $account)
            <tr>
                <td>
                    <form>
                        <input type="hidden" name="change_custom_id" value="1">
                        <input type="hidden" name="account_id" value="{{ $account['id'] }}">
                        <input type="text" name="custom_id" value="{{ $account['custom_id'] }}" size="10">
                        <button type="submit">set c.ID</button>
                    </form>
                </td>
                <td>{{ $account['type'] == \App\Networks\Telegram\Enums\TelegramAccountType::premium->value ? 'PR' : ''}}
                    @if ($account['type'] == \App\Networks\Telegram\Enums\TelegramAccountType::standard->value)
                        <form style="display: inline">
                            <input type="hidden" name="set_premium" value="1">
                            <input type="hidden" name="account_id" value="{{ $account['id'] }}">
                            <button type="submit">сделать PR</button>
                        </form>
                    @endif
                    @if ($account['type'] == \App\Networks\Telegram\Enums\TelegramAccountType::premium->value)
                        <form style="display: inline">
                            <input type="hidden" name="set_standard" value="1">
                            <input type="hidden" name="account_id" value="{{ $account['id'] }}">
                            <button type="submit">убрать PR</button>
                        </form>
                    @endif
                </td>
                <td>{{ $account['phone_number'] }}</td>
                <td>{{ $account['status'] }}</td>
                <td>{{ $account['android_status'] }}</td>
                <td>
                    <form style="display: inline">
                    <select name="purpose">
                        @foreach (\App\Networks\Telegram\Enums\TelegramPurpose::all() as $purpose)
                            <option value="{{ $purpose }}" @selected($account['purpose'] == $purpose)>
                                {{ $purpose }}
                            </option>
                        @endforeach
                    </select>
                        <input type="hidden" name="set_purpose" value="1">
                        <input type="hidden" name="account_id" value="{{ $account['id'] }}">
                        <button type="submit">V</button>
                    </form>
                </td>
                <td>{{ ($account['premium_expiration_date'])
                        ? Carbon\Carbon::parse($account['premium_expiration_date'])->format("d.m.Y")
                        : ''}}</td>
                <td>
                    @if ($account['status'] == \App\Enums\AccountStatus::unauthorized->value)
                        <form>
                            <input type="hidden" name="create_authenticate_action" value="1">
                            <input type="hidden" name="account_id" value="{{ $account['id'] }}">
                            <button type="submit">начать Web авторизацию</button>
                        </form>
                    @endif
                </td>
                <td>
                    @if ($account['android_status'] == \App\Enums\AccountStatus::unauthorized->value)
                        <form>
                            <input type="hidden" name="create_android_authenticate_action" value="1">
                            <input type="hidden" name="account_id" value="{{ $account['id'] }}">
                            <button type="submit">начать Android авторизацию</button>
                        </form>
                    @endif
                </td>
                <td>
                    <form>
                        <input type="hidden" name="ban_account" value="1">
                        <input type="hidden" name="account_id" value="{{ $account['id'] }}">
                        <button type="submit">Ban!</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endisset
</body>
</html>
