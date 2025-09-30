document.addEventListener('click',function(e){
    const t=e.target;
    if(t.matches('[data-confirm]')){
        if(!confirm(t.getAttribute('data-confirm'))){e.preventDefault();}
    }
    if(t.closest && t.closest('.toggle')){
        const btn=t.closest('.toggle');
        const nav=document.getElementById('site-nav');
        if(nav){
            const isOpen=nav.classList.toggle('show');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }
});

function formatCurrency(n){
    try{ return new Intl.NumberFormat(undefined,{style:'currency',currency:'USD'}).format(Number(n||0)); }catch(e){ return '$'+Number(n||0).toFixed(2); }
}
window.formatCurrency=formatCurrency;

