@if(session('success'))
    <div class="mt-4 mb-4 p-4 bg-green-50 text-green-800 rounded-md">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mt-4 mb-4 p-4 bg-red-50 text-red-800 rounded-md">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
