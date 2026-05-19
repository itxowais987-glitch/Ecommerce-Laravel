<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Dark Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#0f172a] text-slate-100 font-sans min-h-screen flex flex-col md:flex-row" x-data="{ sidebarOpen: false }">

    <div class="md:hidden bg-[#020617] border-b border-slate-800 p-4 flex justify-between items-center w-full">
        <div class="text-lg font-bold tracking-wider text-indigo-400">MY DASHBOARD</div>
        <button @click="sidebarOpen = !sidebarOpen" class="text-slate-400 hover:text-white focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>

    <aside :class="sidebarOpen ? 'block' : 'hidden'" class="w-full md:w-64 bg-[#020617] border-r border-slate-800 p-6 flex flex-col justify-between md:flex fixed md:relative z-50 h-screen md:h-auto min-h-screen">
        <div>
            <div class="flex justify-between items-center mb-8 md:block">
                <div class="text-xl font-bold tracking-wider text-indigo-400 text-center md:text-left">
                    MY DASHBOARD
                </div>
                <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <nav class="space-y-1.5">
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-indigo-600/10 text-indigo-400 border border-indigo-500/20 font-medium transition">
                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/50 hover:text-white transition group">
                    <span class="w-2 h-2 rounded-full bg-transparent group-hover:bg-slate-400 transition"></span>
                    <span>Analytics</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/50 hover:text-white transition group">
                    <span class="w-2 h-2 rounded-full bg-transparent group-hover:bg-slate-400 transition"></span>
                    <span>Settings</span>
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-800/60 flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-indigo-600/20 border border-indigo-500/30 flex items-center justify-center text-indigo-400 font-bold uppercase">
                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
            </div>
            <div class="overflow-hidden">
<div class="text-sm font-semibold text-slate-200 truncate">{{ Auth::user()->name ?? 'Guest' }}</div>
<div class="text-xs text-slate-400 truncate">{{ Auth::user()->email ?? 'No Email' }}</div>    
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0">
        
       <header class="bg-[#020617]/50 backdrop-blur-md border-b border-slate-800/60 h-16 px-6 flex items-center justify-between sticky top-0 z-40">
    <h1 class="text-lg font-semibold text-slate-200">Overview</h1>
    
    <div class="flex items-center space-x-3 sm:space-x-4">
        
        <div class="flex items-center space-x-2 border-r border-slate-800/80 pr-3 sm:pr-4">
            <a href="/login" class="text-slate-400 hover:text-slate-200 text-sm font-medium px-3 py-1.5 rounded-xl hover:bg-slate-800/40 transition focus:outline-none">
                Log In
            </a>
            
            <a href="/signup" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium px-4 py-1.5 rounded-xl shadow-lg shadow-indigo-600/15 transition focus:outline-none focus:ring-2 focus:ring-indigo-500/40">
                Sign Up
            </a>
        </div>

        <button class="p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800/50 transition focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
        </button>
        
        <form action="/logout" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-rose-500/10 text-rose-400 border border-rose-500/20 px-4 py-1.5 rounded-xl text-sm font-medium hover:bg-rose-600 hover:text-white transition shadow-sm focus:outline-none focus:ring-2 focus:ring-rose-500/40">
                Logout
            </button>
        </form>
        
    </div>
</header>
        <div class="p-6 space-y-6 flex-1 max-w-[1600px] w-full mx-auto">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-[#020617] p-6 rounded-2xl border border-slate-800/80 shadow-xl relative overflow-hidden group hover:border-slate-700 transition duration-300">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-600/5 rounded-full blur-2xl group-hover:bg-indigo-600/10 transition"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-sm font-medium text-slate-400 tracking-wide">Total Users</div>
                            <div class="text-3xl font-bold text-white mt-2 tracking-tight">{{ rand(100,1250) }}</div>
                        </div>
                        <span class="text-xs font-medium text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded-md flex items-center">
                            ↑ 12%
                        </span>
                    </div>
                </div>

                <div class="bg-[#020617] p-6 rounded-2xl border border-slate-800/80 shadow-xl relative overflow-hidden group hover:border-slate-700 transition duration-300">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-600/5 rounded-full blur-2xl group-hover:bg-emerald-600/10 transition"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-sm font-medium text-slate-400 tracking-wide">Monthly Revenue</div>
                            <div class="text-3xl font-bold text-emerald-400 mt-2 tracking-tight">${{ rand(1000,2000) }} </div>
                        </div>
                        <span class="text-xs font-medium text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded-md flex items-center">
                            ↑ 8.4%
                        </span>
                    </div>
                </div>

                <div class="bg-[#020617] p-6 rounded-2xl border border-slate-800/80 shadow-xl relative overflow-hidden group hover:border-slate-700 transition duration-300 sm:col-span-2 lg:col-span-1">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-amber-600/5 rounded-full blur-2xl group-hover:bg-amber-600/10 transition"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-sm font-medium text-slate-400 tracking-wide">Active Sessions</div>
                            <div class="text-3xl font-bold text-indigo-400 mt-2 tracking-tight">{{ rand(1,500) }}</div>
                        </div>
                        <span class="text-xs font-medium text-rose-400 bg-rose-500/10 px-2 py-1 rounded-md flex items-center">
                            ↓ 2.1%
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-[#020617] rounded-2xl border border-slate-800/80 shadow-xl overflow-hidden">
                <div class="p-6 border-b border-slate-800/60 flex justify-between items-center flex-wrap gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-200">Recent Registrations</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Live update of incoming platform users.</p>
                    </div>
                    <button class="text-xs font-medium bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg border border-slate-700 transition">View All</button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900/50 border-b border-slate-800/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-6">User</th>
                                <th class="py-3 px-6">Status</th>
                                <th class="py-3 px-6">Role</th>
                                <th class="py-3 px-6 text-right">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-800/40">
                            <tr class="hover:bg-slate-900/30 transition">
                                <td class="py-3.5 px-6 font-medium text-slate-200">Arsalan Khan</td>
                                <td class="py-3.5 px-6"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400">Active</span></td>
                                <td class="py-3.5 px-6 text-slate-400">Administrator</td>
                                <td class="py-3.5 px-6 text-right text-slate-400">2 mins ago</td>
                            </tr>
                            <tr class="hover:bg-slate-900/30 transition">
                                <td class="py-3.5 px-6 font-medium text-slate-200">Ayesha Malik</td>
                                <td class="py-3.5 px-6"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-500/10 text-amber-400">Pending</span></td>
                                <td class="py-3.5 px-6 text-slate-400">Editor</td>
                                <td class="py-3.5 px-6 text-right text-slate-400">1 hour ago</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

           

           

            
    </main>

</body>
</html>