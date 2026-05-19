<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Dark Signup & Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">

    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="text-center text-xs font-bold tracking-widest text-indigo-400 uppercase mb-3">
            MY DASHBOARD
        </div>
        <h2 class="text-center text-3xl font-extrabold text-white tracking-tight">
            Create Your Account
        </h2>
        <p class="mt-2 text-center text-sm text-slate-400">
            Already have an account? 
            <a href="/login" class="font-medium text-indigo-400 hover:text-indigo-300 transition duration-150 ease-in-out underline underline-offset-4">
                Log In
            </a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0">
        <div class="bg-[#020617] py-8 px-4 shadow-2xl rounded-2xl sm:px-10 border border-slate-800/80 relative overflow-hidden group">
            
            <div class="absolute top-0 inset-x-0 h-[2px] bg-gradient-to-r from-transparent via-indigo-500 to-transparent opacity-80"></div>

            <form action="/signupuser" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Full Name
                    </label>
                    <div class="relative">
                        <input id="name" name="name" type="text" required autocomplete="name" placeholder="Enter your name"
                            class="block w-full bg-[#0f172a] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Email Address
                    </label>
                    <div class="relative">
                        <input id="email" name="email" type="email" required autocomplete="email" placeholder="you@example.com"
                            class="block w-full bg-[#0f172a] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="••••••••"
                            class="block w-full bg-[#0f172a] border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition duration-150 ease-in-out">
                    </div>
                </div>

                <div class="flex items-center">
                    <input id="terms" name="terms" type="checkbox" required class="w-4 h-4 rounded bg-[#0f172a] border-slate-800 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-0 bg-transparent">
                    <label for="terms" class="ml-2 text-xs text-slate-400">
                        I agree to the <a href="#" class="text-indigo-400 hover:underline">Terms</a> & <a href="#" class="text-indigo-400 hover:underline">Privacy Policy</a>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-600/15 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-[#020617] focus:ring-indigo-500 transition duration-150 ease-in-out">
                        Create Account
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-800"></div>
                    </div>
                    <div class="relative flex justify-center text-xs uppercase tracking-wider">
                        <span class="px-3 bg-[#020617] text-slate-500">
                            Or continue with
                        </span>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <a href="/auth/google" class="w-full inline-flex justify-center items-center space-x-2 py-2.5 px-4 border border-slate-800 rounded-xl bg-[#0f172a] text-sm font-medium text-slate-300 hover:bg-slate-800/60 hover:text-white transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 text-rose-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12.24 10.285V13.4h6.887c-.275 1.565-1.88 4.604-6.887 4.604-4.33 0-7.866-3.577-7.866-8s3.536-8 7.866-8c2.46 0 4.105 1.025 5.047 1.926l2.427-2.334C17.955 2.192 15.34 1 12.24 1 6.033 1 1 6.033 1 12.24s5.033 11.24 11.24 11.24c6.478 0 10.793-4.537 10.793-10.986 0-.746-.08-1.32-.176-1.886H12.24z"/></svg>
                        <span>Google</span>
                    </a>
                    
                    <a href="/auth/github" class="w-full inline-flex justify-center items-center space-x-2 py-2.5 px-4 border border-slate-800 rounded-xl bg-[#0f172a] text-sm font-medium text-slate-300 hover:bg-slate-800/60 hover:text-white transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 text-slate-100" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.01.069-.01 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                        <span>GitHub</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>