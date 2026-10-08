/* HR Portal - base JS */
$(function(){
  const CSRF = (typeof window._csrf !== 'undefined') ? window._csrf : '';
  const APP_URL = (typeof window._appUrl !== 'undefined') ? window._appUrl : '';
  // Normalize base so we never miss the trailing slash between host and path.
  const BASE = APP_URL.replace(/\/+$/, '') + '/';

  // ---- Sidebar toggle (mobile) ----
  $('#sidebarToggle').on('click', function(){ $('#sidebar').toggleClass('open'); });
  $(document).on('click', function(e){ if(!$(e.target).closest('#sidebar, #sidebarToggle').length){ $('#sidebar').removeClass('open'); } });

  // ---- Auto-hide toasts ----
  $('.toast').each(function(){ var t=$(this); setTimeout(function(){ t.fadeOut(); }, 5000); });

  // ---- DataTables enhance ----
  $('table.data-table').each(function(){
    if ($.fn.DataTable) {
      $(this).DataTable({ responsive:true, pageLength:10, language:{ search:'Filter:' } });
    }
  });

  // ---- Global search (people) ----
  let searchTimer=null;
  $('#globalSearch').on('input', function(){
    const q=$(this).val().trim();
    clearTimeout(searchTimer);
    if(q.length<2){ $('#searchResults').addClass('d-none').html(''); return; }
    searchTimer=setTimeout(function(){
      $.get(BASE+'employee/search?q='+encodeURIComponent(q), function(res){
        if(res.error){ return; }
        let html='';
        res.forEach(function(u){
          html+='<a class="dropdown-item d-flex align-items-center gap-2 py-2" href="'+BASE+'employee/show/'+u.id+'">'
            +'<img class="avatar-thumb" src="'+(u.avatar||'')+'">'
            +'<div><strong>'+u.name+'</strong><br><small class="text-muted">'+u.employee_id+' · '+(u.department_name||'')+'</small></div></a>';
        });
        if(!html){ html='<div class="dropdown-item text-muted">No matches</div>'; }
        $('#searchResults').html(html).removeClass('d-none');
      });
    }, 300);
  });

  // ---- Notification polling ----
  function pollNotifications(){
    $.get(BASE+'notification/count', function(res){
      if(res.unread>0){ $('#notifBadge').text(res.unread).removeClass('d-none'); } else { $('#notifBadge').addClass('d-none'); }
    });
  }
  function loadNotifications(){
    $.get(BASE+'notification/latest', function(res){
      let html='';
      res.notifications.forEach(function(n){
        const cls = n.is_read ? 'text-muted' : '';
        html+='<a class="dropdown-item '+cls+'" href="'+BASE+'notification/read/'+n.id+'"><div class="small"><strong>'+n.title+'</strong></div>'
          +'<div class="text-truncate">'+(n.message||'')+'</div><small class="text-muted">'+n.created_at+'</small></a>';
      });
      $('#notifList').html(html || '<div class="dropdown-item text-muted">No notifications</div>');
      $('#notifBadge').text(res.unread||'').toggleClass('d-none', res.unread===0);
    });
  }
  $('#notifMenu').on('show.bs.dropdown', loadNotifications);
  $('#markAllRead').on('click', function(e){ e.preventDefault(); $.post(BASE+'notification/readAll',{_csrf:CSRF},function(){ $('#notifBadge').addClass('d-none'); }); });
  pollNotifications();
  setInterval(pollNotifications, 60000);

  // ---- Check in / out ----
  $('#checkinBtn').on('click', function(){
    const btn=$(this);
    $.post(BASE+'attendance/checkin',{_csrf:CSRF},function(){ Swal.fire({icon:'success',title:'Checked in!',toast:true,position:'top-end',timer:2000,showConfirmButton:false}); btn.attr('disabled',true); });
  });

  // ---- Confirmation modals for destructive actions ----
  $(document).on('submit','form.confirm-form', function(e){
    e.preventDefault();
    const f=$(this);
    Swal.fire({title:'Are you sure?',text:'This action cannot be undone.',icon:'warning',
      showCancelButton:true,confirmButtonColor:'#dc3545',confirmButtonText:'Yes, continue'})
      .then(function(r){ if(r.isConfirmed){ f.off('submit').submit(); } });
  });

  // ---- Dark mode toggle ----
  if(localStorage.getItem('hr-dark')==='1'){ $('body').addClass('dark'); }
  $(document).on('click','#darkToggle',function(){ $('body').toggleClass('dark'); localStorage.setItem('hr-dark', $('body').hasClass('dark')?'1':'0'); });

  // ---- Birthday: dismiss banner & send wishes (global) ----
  $(document).on('click', '#dismissBirthday', function(){
    $('#birthdayBanner').fadeOut();
    $.post(BASE+'birthday/dismiss', {_csrf: CSRF});
  });
  $(document).on('click', '.wish-btn', function(){
    const btn = $(this), id = btn.data('id');
    $.post(BASE+'birthday/wish/'+id, {_csrf: CSRF}, function(res){
      Swal.fire({icon:'success', title:'🎉 ' + res.message, toast:true, position:'top-end', timer:2500, showConfirmButton:false});
    });
  });
});