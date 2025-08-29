<?php
// views/partials/calendar_widget.php
// Widget de calendario con MODAL de tarjeta blanca al hacer clic en evento (estilo V38 mejorado).

// Fallback del endpoint si no se inyecta $calUrl
if (!isset($calUrl) || !$calUrl) {
    if (function_exists('base_url')) {
        $calUrl = rtrim(base_url('/api/calendar_events.php'), '/');
    } else {
        $calUrl = 'api/calendar_events.php';
    }
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>

<style>
  /* Contenedor */
  #lms-calendar { padding: 10px 12px; }
  /* Modal (tarjeta blanca) */
  .ev-modal-backdrop{position:fixed;inset:0;background:rgba(10,20,40,.45);display:none;align-items:center;justify-content:center;z-index:9999}
  .ev-modal{background:#fff;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.2);width:min(680px,92vw);padding:18px}
  .ev-modal h3{margin:0 0 6px}
  .ev-modal .meta{font-size:13px;color:#6b7280;margin-bottom:8px}
  .ev-modal .imgwrap{margin:8px 0;border-radius:12px;overflow:hidden;max-height:300px}
  .ev-modal .imgwrap img{width:100%;height:100%;object-fit:cover;display:block}
  .ev-modal .desc{white-space:pre-wrap;color:#334155}
  .ev-modal .actions{display:flex;gap:10px;justify-content:flex-end;margin-top:12px}
  .btn{border:0;border-radius:10px;padding:10px 14px;cursor:pointer}
  .btn-secondary{background:#f1f5f9}
  .btn-primary{background:#1B64AE;color:#fff}

  /* Colores por estado (opcional) */
  .fc-event{border-color:var(--ev-bg,#1B64AE)!important;background-color:var(--ev-bg,#1B64AE)!important}
  .ev-upcoming{--ev-bg:#F7AB2E}.ev-ending{--ev-bg:#E6403A}.ev-progress{--ev-bg:#10B981}.ev-task{--ev-bg:#F59E0B}
</style>

<div id="lms-calendar" class="card p-3 mt-3">
  <div class="fw-bold mb-2">Calendario de actividades</div>
  <div id="lms-calendar-grid"></div>
</div>

<!-- Modal tarjeta blanca -->
<div class="ev-modal-backdrop" id="evModal" aria-hidden="true">
  <div class="ev-modal" role="dialog" aria-modal="true" aria-labelledby="evTitle">
    <h3 id="evTitle">Detalle del evento</h3>
    <div class="meta" id="evDates"></div>
    <div class="imgwrap" id="evImg" style="display:none"></div>
    <div class="desc" id="evDesc"></div>
    <div class="actions">
      <a href="#" id="evOpenLink" class="btn btn-primary" target="_blank" rel="noopener" style="display:none">Abrir enlace</a>
      <button class="btn btn-secondary" id="evClose">Cerrar</button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var gridEl = document.getElementById('lms-calendar-grid');
  if (!gridEl) return;

  function fmtDate(d, withTime){
    if(!d) return '';
    d = (d instanceof Date) ? d : new Date(d);
    var opt = withTime ? {dateStyle:'medium', timeStyle:'short'} : {dateStyle:'medium'};
    return new Intl.DateTimeFormat('es-ES', opt).format(d);
  }

  function setBadgeByTime(info){
    try{
      var now=new Date(), s=info.event.start?new Date(info.event.start):null, e=info.event.end?new Date(info.event.end):null;
      if (info.event.extendedProps && info.event.extendedProps.tipo==='tarea') return 'ev-task';
      if (s&&e && s<=now && now<=e) return 'ev-progress';
      if (s && (s-now)/36e5<=48 && (s-now)>=0) return 'ev-upcoming';
      if (e && (e-now)/36e5<=24 && (e-now)>=0) return 'ev-ending';
      return '';
    }catch(_){ return ''; }
  }

  function openModal(ev){
    var bd = document.getElementById('evModal');
    var title = document.getElementById('evTitle');
    var dates = document.getElementById('evDates');
    var desc  = document.getElementById('evDesc');
    var imgWrap = document.getElementById('evImg');
    var aOpen = document.getElementById('evOpenLink');

    title.textContent = ev.title || 'Evento';

    var d1 = fmtDate(ev.start, !ev.allDay);
    var d2 = ev.end ? fmtDate(ev.end, !ev.allDay) : '';
    dates.textContent = d2 ? (d1 + ' — ' + d2) : d1;

    var ext = ev.extendedProps || {};
    var txt = (ext.descripcion || '').toString().trim();
    if (ext.tipo)      txt += (txt? '\n' : '') + 'Tipo: ' + ext.tipo;
    if (ext.audience)  txt += (txt? '\n' : '') + 'Audiencia: ' + ext.audience;
    if (ext.course_id) txt += (txt? '\n' : '') + 'Curso ID: ' + ext.course_id;
    desc.textContent = txt || 'Sin descripción';

    imgWrap.innerHTML = '';
    if (ext.image) {
      var img = document.createElement('img');
      img.src = ext.image; img.alt = ev.title || 'Imagen del evento'; img.loading = 'lazy';
      imgWrap.appendChild(img);
      imgWrap.style.display='';
    } else {
      imgWrap.style.display='none';
    }

    if (ev.url) {
      aOpen.href = ev.url;
      aOpen.style.display = '';
    } else {
      aOpen.removeAttribute('href');
      aOpen.style.display = 'none';
    }

    bd.style.display='flex';
    document.getElementById('evClose').onclick = function(){ bd.style.display='none'; };
    bd.onclick = function(e){ if(e.target===bd) bd.style.display='none'; };
  }

  var cal = new FullCalendar.Calendar(gridEl, {
    height: 'auto',
    contentHeight: 640,
    initialView: 'dayGridMonth',
    locale: 'es',
    buttonText: { today:'hoy', month:'mes', week:'semana', list:'agenda' },
    noEventsText: 'No hay eventos para mostrar',
    allDayText: 'Todo el día',
    weekText: 'Sm',
    moreLinkText: 'más',
    firstDay: 1,
    headerToolbar: {left:'prev,next today', center:'title', right:'dayGridMonth,timeGridWeek,listWeek'},
    eventTimeFormat: {hour:'2-digit', minute:'2-digit', hour12:false},

    events: function(info, success, failure){
      var endpoint = '<?= addslashes($calUrl) ?>';
      var sep = endpoint.indexOf('?') !== -1 ? '&' : '?';
      var url = endpoint + sep + 'start=' + encodeURIComponent(info.startStr) + '&end=' + encodeURIComponent(info.endStr);
      fetch(url, {credentials:'include'})
        .then(function(r){ return r.json().catch(function(){ return []; }); })
        .then(function(data){ if(Array.isArray(data)){ success(data); } else { success([]); } })
        .catch(function(){ success([]); });
    },

    eventDidMount: function(info){
      var c = setBadgeByTime(info);
      if (c) info.el.classList.add(c);
      if (c==='ev-upcoming') info.el.style.setProperty('--ev-bg','#F7AB2E');
      else if (c==='ev-ending') info.el.style.setProperty('--ev-bg','#E6403A');
      else if (c==='ev-progress') info.el.style.setProperty('--ev-bg','#10B981');
      else if (c==='ev-task') info.el.style.setProperty('--ev-bg','#F59E0B');
      else info.el.style.setProperty('--ev-bg','#1B64AE');
    },

    eventClick: function(info){
      info.jsEvent.preventDefault();
      openModal(info.event);
    }
  });

  cal.render();
});
</script>
