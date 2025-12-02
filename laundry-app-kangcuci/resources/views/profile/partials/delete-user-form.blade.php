<section>
    <p class="text-sm text-gray-600 mb-6">
        Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
    </p>

    <form method="post" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')

        <button 
            type="button"
            onclick="if(confirm('Are you sure you want to delete your account?')) this.closest('form').submit()"
            class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg"
        >
            Delete Account
        </button>
    </form>
</section>