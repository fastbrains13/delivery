// Simple polling and assign actions for dispatch UI
document.addEventListener('DOMContentLoaded', function(){
    const list = document.getElementById('dispatch-list');
    const poll = () => {
        fetch('/admin/dispatch/poll')
            .then(r => r.json())
            .then(data => {
                if (!Array.isArray(data)) return;
                list.innerHTML = '';
                data.forEach(o => {
                    const li = document.createElement('div');
                    li.className = 'order-item';
                    li.innerHTML = `<strong>#${o.id}</strong> ${o.customer_name || ''} — ${o.total} ₽ <button data-id="${o.id}" class="assign">Назначить</button>`;
                    list.appendChild(li);
                });
                document.querySelectorAll('.assign').forEach(b=>b.addEventListener('click', e=>{
                    const id = e.target.getAttribute('data-id');
                    const driver = prompt('ID курьера для назначения (введите число)');
                    if (!driver) return;
                    fetch('/admin/dispatch/assign', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'order_id='+encodeURIComponent(id)+'&driver_id='+encodeURIComponent(driver)})
                        .then(()=>poll());
                }));
            }).catch(()=>{});
    };
    poll();
    setInterval(poll, 5000);
});
