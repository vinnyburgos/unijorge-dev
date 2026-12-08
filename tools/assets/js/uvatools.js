(function ($) {
  
  if ($('#lyceum-table')) {
    loadLyceum();
  }

  if ($('#lead-table')) {
    loadLead();
  }
  
  function loadLyceum() {
    var table = $('#lyceum-table').DataTable({
      initComplete: function (settings, json) {
        $('#lyceum-table').show();
        $('.table-loading').hide();
      }
    });

    $('#lyceum-table').on('click', 'svg.edit', function (e) {
      var tr = $(e.target).parents('tr');

      $('#lyceum-index').val(table.row(tr).index());
      $('#lyceum-id').val($(tr).find('td:eq(0)').text());
      $('#lyceum-tipo_ingresso_codigo').val($(tr).find('td:eq(1)').text());
      $('#lyceum-tipo_ingresso_descricao').val($(tr).find('td:eq(2)').text());
      $('#lyceum-modalidade_codigo').val($(tr).find('td:eq(3)').text());
      $('#lyceum-modalidade_descicao').val($(tr).find('td:eq(4)').text());
      $('#lyceum-campus_codigo').val($(tr).find('td:eq(5)').text());
      $('#lyceum-campus_descricao').val($(tr).find('td:eq(6)').text());
      $('#lyceum-curso_codigo').val($(tr).find('td:eq(7)').text());
      $('#lyceum-curso_descricao').val($(tr).find('td:eq(8)').text());
      $('#lyceum-turno_codigo').val($(tr).find('td:eq(9)').text());
      $('#lyceum-turno_descricao').val($(tr).find('td:eq(10)').text());
      $('#lyceum-oferta').val($(tr).find('td:eq(11)').text());

      $('#integradorModal').modal('toggle');
    });

    $('#lyceum-table').on('click', 'svg.delete', function (e) {
      var tr = $(e.target).parents('tr');
      var id = $(tr).find('td:eq(0)').text();
      if (confirm('Tem certeza que deseja deletar esse registro?')) {
        $.ajax({
          type: 'POST',
          url: 'lyceum-api.php',
          data: { function: 'delete', id: id },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              table
                .row($(e.target).parents('tr'))
                .remove()
                .draw();

              $.notify('<i class="fa fa-check"></i>Registro removido com sucesso!', {
                type: 'success',
                allow_dismiss: true,
                delay: 2000,
                showProgressbar: true,
                timer: 300,
                animate: {
                  enter: 'animated fadeInDown',
                  exit: 'animated fadeOutUp'
                }
              });

            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });


      }
    });

    $('#lyceum-add').on('click', function (e) {
      $('#lyceum-index').val(0);
      $('#lyceum-id').val(0);
      $('#lyceum-tipo_ingresso_codigo').val('');
      $('#lyceum-tipo_ingresso_descricao').val('');
      $('#lyceum-modalidade_codigo').val('');
      $('#lyceum-modalidade_descicao').val('');
      $('#lyceum-campus_codigo').val('');
      $('#lyceum-campus_descricao').val('');
      $('#lyceum-curso_codigo').val('');
      $('#lyceum-curso_descricao').val('');
      $('#lyceum-turno_codigo').val('');
      $('#lyceum-turno_descricao').val('');
      $('#lyceum-oferta').val('');

      $('#integradorModal').modal('toggle');
    });

    $('#send-editor-lyceum').on('click', function (e) {

      var index = $('#lyceum-index').val();
      var id = $('#lyceum-id').val();
      var tipo_ingresso_codigo = $('#lyceum-tipo_ingresso_codigo').val();
      var tipo_ingresso_descricao = $('#lyceum-tipo_ingresso_descricao').val();
      var modalidade_codigo = $('#lyceum-modalidade_codigo').val();
      var modalidade_descicao = $('#lyceum-modalidade_descicao').val();
      var campus_codigo = $('#lyceum-campus_codigo').val();
      var campus_descricao = $('#lyceum-campus_descricao').val();
      var curso_codigo = $('#lyceum-curso_codigo').val();
      var curso_descricao = $('#lyceum-curso_descricao').val();
      var turno_codigo = $('#lyceum-turno_codigo').val();
      var turno_descricao = $('#lyceum-turno_descricao').val();
      var oferta = $('#lyceum-oferta').val();

      if (id >= 0 && tipo_ingresso_codigo && tipo_ingresso_descricao && modalidade_codigo && modalidade_descicao && campus_codigo && campus_descricao && curso_codigo && curso_descricao && turno_codigo && turno_descricao && oferta) {
        var functionType = id > 0 ? 'update' : 'insert';
        $.ajax({
          type: 'POST',
          url: 'lyceum-api.php',
          data: { function: functionType, id: id, tipo_ingresso_codigo: tipo_ingresso_codigo, tipo_ingresso_descricao: tipo_ingresso_descricao, modalidade_codigo: modalidade_codigo, modalidade_descicao: modalidade_descicao, campus_codigo: campus_codigo, campus_descricao: campus_descricao, curso_codigo: curso_codigo, curso_descricao: curso_descricao, turno_codigo: turno_codigo, turno_descricao: turno_descricao, oferta: oferta },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              if (id > 0) {
                table.row(index)
                  .data([id,
                    tipo_ingresso_codigo,
                    tipo_ingresso_descricao,
                    modalidade_codigo,
                    modalidade_descicao,
                    campus_codigo,
                    campus_descricao,
                    curso_codigo,
                    curso_descricao,
                    turno_codigo,
                    turno_descricao,
                    oferta,
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit edit"><path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path><polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon></svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x delete"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
                  ])
                  .draw(false);

                $.notify('<i class="fa fa-check"></i>Registro atualizado com sucesso!', {
                  type: 'success',
                  allow_dismiss: true,
                  delay: 2000,
                  showProgressbar: true,
                  timer: 300,
                  animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                  }
                });
              } else {
                table.row
                  .add([response.id,
                    tipo_ingresso_codigo,
                    tipo_ingresso_descricao,
                    modalidade_codigo,
                    modalidade_descicao,
                    campus_codigo,
                    campus_descricao,
                    curso_codigo,
                    curso_descricao,
                    turno_codigo,
                    turno_descricao,
                    oferta,
                    '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit edit"><path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path><polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon></svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x delete"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
                  ])
                  .draw(false);

                $.notify('<i class="fa fa-check"></i>Registro adicionado com sucesso!', {
                  type: 'success',
                  allow_dismiss: true,
                  delay: 2000,
                  showProgressbar: true,
                  timer: 300,
                  animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                  }
                });
              }
              $('#integradorModal').modal('hide');

            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Todos os campos são obrigatórios!');
      }
    });
  }

  function loadLead() {
    var table = $('#lead-table').DataTable({
      columnDefs: [{
        orderable: false,
        targets: 0
      }],
      order: [[1, 'asc']],
      initComplete: function (settings, json) {
        $('#lead-table').show();
        $('.table-loading').hide();
      }
    });

    $('#lead-export-btn').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        $.ajax({
          type: 'POST',
          url: 'lead-api.php',
          data: { function: 'setsession', ids: ids },
          dataType: 'json',
          success: function (response) {
            if (response.success) {
              window.location = 'lead-api.php?function=export';
            } else {
              alert('Algo deu errado, favor tentar novamente!');
            }
          },
          error: function (xhr, ajaxOptions, thrownError) {
            alert('Algo deu errado na requisição, favor tentar novamente!');
          }
        });
      } else {
        alert('Selecione ao menos 1 registro para exportar');
      }
    });

    $('#lead-export-del').on('click', function () {
      var ids = [];
      $('input:checkbox[name="selected-rows"]:checked').each(function (index, elem) {
        ids.push(parseInt($(elem).val()));
      });

      if (ids.length >= 1) {
        if (confirm('Tem certeza que deseja deletar os registros selecionados?')) {
          $.ajax({
            type: 'POST',
            url: 'lead-api.php',
            data: { function: 'setsession', ids: ids },
            dataType: 'json',
            success: function (response) {
              if (response.success) {
                $.ajax({
                  type: 'POST',
                  url: 'lead-api.php',
                  data: { function: 'delete', ids: ids },
                  dataType: 'json',
                  success: function (response) {
                    if (response.success) {
                      location.reload();
                    } else {
                      alert('Algo deu errado, favor tentar novamente!');
                    }
                  },
                  error: function (xhr, ajaxOptions, thrownError) {
                    alert('Algo deu errado na requisição, favor tentar novamente!');
                  }
                });
              } else {
                alert('Algo deu errado, favor tentar novamente!');
              }
            },
            error: function (xhr, ajaxOptions, thrownError) {
              alert('Algo deu errado na requisição, favor tentar novamente!');
            }
          });
        }
      } else {
        alert('Selecione ao menos 1 registro para deletar');
      }
    });

    $('#lead-select-all').on('change', function (e) {
      $('input:checkbox[name="selected-rows"]').prop('checked', $(e.target).is(":checked"));
    });
  }

}(jQuery));
