@if($user == true)
    <h1>Welcome {{ $user->name }}</h1>
@else
    <h1>not a valid user</h1>
@endif







