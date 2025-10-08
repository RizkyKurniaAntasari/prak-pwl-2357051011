<nav class="bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="/" class="text-lg font-bold">MyApp</a>
            </div>

            <!-- Menu (desktop) -->
            <div class="hidden md:flex space-x-8 items-center">
                <a href="/" class="hover:text-gray-200">Home</a>
                <a href="/list_user" class="hover:text-gray-200">Users</a>
                <a href="/profile" class="hover:text-gray-200">Profile</a>
            </div>

            <!-- Mobile button -->
            <div class="flex items-center md:hidden">
                <button id="menu-btn" class="focus:outline-none">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-blue-700">
        <a href="/" class="block px-4 py-2 hover:bg-blue-800">Home</a>
        <a href="/list_user" class="block px-4 py-2 hover:bg-blue-800">Users</a>
        <a href="/profile" class="block px-4 py-2 hover:bg-blue-800">Profile</a>
    </div>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const btn = document.getElementById("menu-btn");
        const menu = document.getElementById("mobile-menu");

        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    });
</script>
