<x-layout>
    <fieldset class="fieldset  mx-auto bg-base-200 border-base-300 rounded-box w-xs border p-4">
        <legend class="fieldset-legend">Register</legend>
        <form action="/register" method="post">
            @csrf
            <label class="label">name</label>
            <input type="text" class="input" placeholder="name" name="name" required/>

            <label class="label">Email</label>
            <input type="email" class="input" placeholder="Email" name="email" required/>

            <label class="label">Password</label>
            <input type="password" class="input" placeholder="Password" name="password" required/>

            <button class="btn btn-neutral mt-4">register</button>
        </form>
    </fieldset>

    @if ($errors->any())
    <div class="text-error text-sm mt-2">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
</x-layout>