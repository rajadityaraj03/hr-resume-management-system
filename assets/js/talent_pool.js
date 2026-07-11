function loadResumes() {
  $.post(base_url + 'resume/fetch_list', $('.filter').serialize(), function (html) {
    $('#candidateList').html(html);
  });
}

$(document).on('keyup change', '.filter, #keyword', loadResumes);

$('.select2').on('select2:select select2:clear', loadResumes);

// $(document).on('select2:select select2:clear', '.filter', function () {
//   loadResumes();
// });


// $(document).on('click', '.candidate-card', function () {
//   let id = $(this).data('id');
//   $('#resumePreview').load(base_url + 'resume/preview/' + id);
// });

$(document).ready(loadResumes);


// ----------------------------------------------------
// function loadResumes() {
//     $.ajax({
//         url: base_url + 'resume/fetch_list',
//         type: 'POST',
//         data: $('.filter').serialize(),
//         success: function (html) {
//             $('#resume-list').html(html);
//         },
//         error: function (xhr) {
//             console.log(xhr.responseText);
//         }
//     });
// }

// // trigger on filter change
// $('.filter').on('change keyup', function () {
//     loadResumes();
// });

// // initial load
// loadResumes();