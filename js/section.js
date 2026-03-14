(function(){
  const grid = document.getElementById('acGrid');
  const search = document.getElementById('acSearch');
  const chips = Array.from(document.querySelectorAll('.ac-chip'));
  const moreBtn = document.getElementById('acMore');
  const cards = () => Array.from(document.querySelectorAll('.ac-card'));

  // Start collapsed if many cards
  function initCollapsed(){
    const list = cards();
    if(list.length >= 10){
      grid.classList.add('is-collapsed');
      moreBtn.style.display = 'inline-flex';
    } else {
      moreBtn.style.display = 'none';
    }
  }
  initCollapsed();

  let currentFilter = 'all';

  function apply(){
    const q = (search?.value || '').trim().toLowerCase();
    cards().forEach(c => {
      const name = (c.getAttribute('data-name') || c.textContent || '').toLowerCase();
      const cat = (c.getAttribute('data-cat') || '').toLowerCase();
      const okFilter = currentFilter === 'all' ? true : cat === currentFilter;
      const okSearch = q ? name.includes(q) : true;
      c.style.display = (okFilter && okSearch) ? '' : 'none';
    });
  }

  // chip filter
  chips.forEach(ch => ch.addEventListener('click', () => {
    chips.forEach(x => x.classList.remove('is-active'));
    ch.classList.add('is-active');
    currentFilter = ch.getAttribute('data-filter') || 'all';
    apply();
  }));

  // search
  if(search){
    search.addEventListener('input', apply);
  }

  // show all / collapse
  if(moreBtn){
    moreBtn.addEventListener('click', () => {
      const collapsed = grid.classList.toggle('is-collapsed');
      moreBtn.textContent = collapsed ? 'Show all departments' : 'Show less';
    });
  }
})();