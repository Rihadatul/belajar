<x-guest-layout>
    <section class="bg-gray-100 min-h-screen flex box-border justify-center items-center">
        <div class="bg-white rounded-2xl flex max-w-4xl p-6 shadow-lg items-center">
            <!-- Left side (form) -->
            <div class="md:w-1/2 px-8">
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <h2 class="font-bold text-3xl text-[#002D74]">Login</h2>
                <p class="text-sm mt-4 text-[#002D74]">If you already a member, easily log in now.</p>

                <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
                    @csrf

                    <!-- Email -->
                    <input class="p-3 mt-6 rounded-xl border focus:outline-none focus:ring-2 focus:ring-sky-500" type="email" name="email" placeholder="Email" required>

                    <!-- Password -->
                    <div class="relative">
                        <input class="p-3 rounded-xl border w-full focus:outline-none focus:ring-2 focus:ring-sky-500" type="password" name="password" id="password" placeholder="Password" required>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="gray" id="togglePassword"
                            class="bi bi-eye absolute top-1/2 right-3 -translate-y-1/2 cursor-pointer z-20"
                            viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/>
                        </svg>
                    </div>

                    <!-- Submit -->
                    <button class="bg-[#002D74] text-white py-2 rounded-xl hover:scale-105 duration-300 hover:bg-[#206ab1] font-medium" type="submit">
                        Login
                    </button>
                </form>

                <!-- OR Divider -->
                <div class="mt-6">
                    <div class="flex items-center">
                        <hr class="flex-grow border-gray-300">
                        <span class="mx-4 text-gray-500 text-sm">OR</span>
                        <hr class="flex-grow border-gray-300">
                    </div>
                </div>

                <!-- Google Login -->
                <button type="button" class="bg-white border py-2 w-full rounded-xl mt-5 flex justify-center items-center text-sm hover:scale-105 duration-300 hover:bg-[#60a8bc4f] font-medium">
                    <svg class="mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="25px">
                        <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303..."></path>
                        <path fill="#FF3D00" d="M6.306,14.691l6.571..."></path>
                        <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977..."></path>
                        <path fill="#1976D2" d="M43.611,20.083H42V20..."></path>
                    </svg>
                    Login with Google
                </button>

                <!-- Forgot Password -->
                <div class="mt-6 text-sm text-right text-blue-600 hover:underline cursor-pointer">
                    Forgot password?
                </div>

                <!-- Register -->
                <div class="mt-4 text-sm flex justify-between items-center">
                    <p class="text-gray-700">Don't have an account?</p>
                    <a href="{{ route('register') }}" class="bg-[#002D74] text-white py-2 px-5 rounded-xl hover:scale-110 hover:bg-[#002c7424] duration-300 font-semibold">
                        Register
                    </a>
                </div>
            </div>

            <!-- Right side (Image) -->
            <div class="hidden md:block md:w-1/2">
                <img class="rounded-2xl max-h-[500px] object-cover" src="https://images.unsplash.com/photo-1552010099-5dc86fcfaa38?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080" alt="login image">
            </div>
        </div>
    </section>

    <!-- Optional JS toggle for password -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const password = document.getElementById('password');
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
        });
    </script>
</x-guest-layout>
