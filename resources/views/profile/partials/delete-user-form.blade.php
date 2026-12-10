<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

   <button type="button"
    class="btn btn-danger"
    data-toggle="modal"
    data-target="#confirm-user-deletion">
    Delete Account
</button>

    
<div class="modal fade" id="confirm-user-deletion" tabindex="-1"
    role="dialog" aria-labelledby="deleteModalLabel"
    aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">
                        Confirm Delete Account
                    </h5>

                    <button type="button" class="close"
                        data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>
                        Are you sure you want to delete your account?
                        Enter your password to confirm.
                    </p>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <input type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>

                        @foreach ($errors->userDeletion->get('password') as $message)
                            <small class="text-danger">{{ $message }}</small>
                        @endforeach
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-danger">
                        Delete Account
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</section>
