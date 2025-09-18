<h4 class="text-md font-semibold text-gray-700 mb-3">Create New Profile</h4>

<form action="{{ route('profile.store') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-gray-700 focus:ring-gray-700 sm:text-sm">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-gray-700 focus:ring-gray-700 sm:text-sm">
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" id="password" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-gray-700 focus:ring-gray-700 sm:text-sm">
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-gray-700 focus:ring-gray-700 sm:text-sm">
    </div>

    <div>
        <button type="submit"
            class="px-4 py-2 bg-gray-800 text-white rounded-lg shadow hover:bg-gray-700">
            Save Profile
        </button>
    </div>
</form>
