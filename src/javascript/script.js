

$(document).ready(function () {

    $('.edit-button').on('click', function () {
        var $task = $(this).closest('.task');
        $task.find('.progress').addClass('hidden');
        $task.find('.task-description').addClass('hidden');
        $task.find('.task-actions').addClass('hidden');
        $task.find('.edit-task').removeClass('hidden');
    });

    $('.progress').on('click', function () {
        if ($(this).is(':checked')) {
            $(this).addClass('done');
        } else {
            $(this).removeClass('done');
        }
    });

    $('.progress').on('change', function () {
        const id = $(this).data('task-id');
        const completed = $(this).is(':checked') ? 'true' : 'false';
        $.ajax({
            url: 'actions/update-progress.php',
            method: 'POST',
            data: { id: id, completed: completed },
            dataType: 'json',
            success: function (response) {
                if (response.success) {

                } else {
                    alert('Edit Error');
                }
            },
            error: function () {
                alert('Error');
            }
        });
    });

    let deleteId = null;

    $('.delete-button').on('click', function (e) {
        e.preventDefault();
        deleteId = $(this).data('task-id');
        $('#delete-modal').removeClass('hidden');
    });

    $('#cancel-delete').on('click', function () {
        $('#delete-modal').addClass('hidden');
        deleteId = null;
    });

    $('#confirm-delete').on('click', function () {
        if (deleteId) {
            window.location.href = `actions/delete.php?id=${deleteId}`;
        }
    });
});

$('#search').on('input', function () {
    const query = $(this).val().toLowerCase();

    $('.task').each(function () {
        const text = $(this).find('.task-description').text().toLowerCase();

        if (text.includes(query)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});




