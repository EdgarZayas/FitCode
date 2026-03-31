document.addEventListener('DOMContentLoaded', function(){
  const sidebar = document.getElementById('appSidebar');
  const toggle = document.getElementById('toggleSidebar');

  if(toggle && sidebar){
    const MOBILE_BREAKPOINT = 992;

    const closeSidebar = () => {
      if (window.innerWidth < MOBILE_BREAKPOINT) {
        sidebar.classList.add('hidden');
        sidebar.classList.remove('flex');
      }
    };

    const openSidebar = () => {
      sidebar.classList.remove('hidden');
      sidebar.classList.add('flex');
    };

    toggle.addEventListener('click', function(e){
      e.stopPropagation();
      if (window.innerWidth < MOBILE_BREAKPOINT) {
        if (sidebar.classList.contains('hidden')) {
          openSidebar();
        } else {
          closeSidebar();
        }
      }
    });

    // close when clicking outside on mobile
    document.addEventListener('click', function(e){
      if(window.innerWidth < MOBILE_BREAKPOINT){
        if(!sidebar.contains(e.target) && !toggle.contains(e.target)){
          closeSidebar();
        }
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth >= MOBILE_BREAKPOINT) {
        sidebar.classList.remove('hidden');
      } else {
        sidebar.classList.add('hidden');
      }
    });
  }

  // small tooltip init
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  tooltipTriggerList.map(function (el) {
    return new bootstrap.Tooltip(el)
  })
});