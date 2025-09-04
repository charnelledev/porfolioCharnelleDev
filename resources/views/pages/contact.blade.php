<x-app-layout>
    @php $title = "Contact"; @endphp

    <section class="max-w-3xl mx-auto py-20">
        <h1 class="text-3xl md:text-4xl font-bold mb-6 text-center">Contact</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-10 text-center">Parle-moi de ton projet et je te répondrai rapidement.</p>

        <form action="{{ route('contact.submit') }}" method="POST" class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 space-y-4">
            @csrf
            <input type="text" name="name" placeholder="Nom" required class="w-full p-3 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            <input type="email" name="email" placeholder="Email" required class="w-full p-3 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
            <textarea name="message" placeholder="Message" rows="5" required class="w-full p-3 rounded border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900"></textarea>
            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow">Envoyer</button>
        </form>
    </section>
</x-app-layout>
