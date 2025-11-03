@push('scripts')
    <script>
        $(document).ready(function() {
            // Add Store Owner Form Submission
            $(document).on('click', '#submit_add_form', function(e) {
                e.preventDefault();
                let form = $('#add_form');
                let formData = new FormData(form[0]);

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        toastr.success(response.success);
                        setTimeout(() => {
                            window.location.href =
                                "{{ route('admin.store-owners.index') }}";
                        }, 1500);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            displayFormErrors(errors, '#add_form_messages');
                        }
                    }
                });
            });

            // Edit Store Owner Form Submission
            $(document).on('click', '#submit_edit_form', function(e) {
                e.preventDefault();
                let form = $('#edit_form');
                let formData = new FormData(form[0]);

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        toastr.success(response.success);
                        setTimeout(() => {
                            window.location.href =
                                "{{ route('admin.store-owners.index') }}";
                        }, 1500);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            displayFormErrors(errors, '#edit_form_messages');
                        }
                    }
                });
            });

            // Delete Store Owner
            $(document).on('click', '.deleteClass', function(e) {
                e.preventDefault();
                let deleteUrl = $(this).attr('href');

                Swal.fire({
                    title: "{{ __('lang.are_you_sure') }}",
                    text: "{{ __('lang.you_wont_be_able_to_revert_this') }}",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: "{{ __('lang.yes_delete_it') }}"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: deleteUrl,
                            type: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                toastr.success(response.success);
                                setTimeout(() => {
                                    location.reload();
                                }, 1500);
                            },
                            error: function(xhr) {
                                toastr.error(xhr.responseJSON.error ||
                                    "{{ __('lang.error_occurred') }}");
                            }
                        });
                    }
                });
            });

            // Helper function to display form errors
            function displayFormErrors(errors, messageContainer) {
                let errorHtml = '<div class="alert alert-danger">';
                $.each(errors, function(field, messages) {
                    errorHtml += messages.join('<br>') + '<br>';
                });
                errorHtml += '</div>';
                $(messageContainer).html(errorHtml);
            }
        });
    </script>
@endpush
<!-- jQuery -->
<script src="{{ asset('assets-front') }}/vendor/libs/jquery/jquery.js"></script>

<!-- Toastr -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
