// Hook sederhana untuk konfirmasi logout (optional, karena sudah pakai link langsung)
document.addEventListener('click', (e)=>{
  const btn = e.target.closest('#logoutBtn');
  if(!btn) return;
  e.preventDefault();
  Swal.fire({
    icon:'question', title:'Keluar?', text:'Anda yakin ingin logout?',
    showCancelButton:true, confirmButtonText:'Ya, keluar', cancelButtonText:'Batal'
  }).then(r=>{ if(r.isConfirmed) location.href = btn.getAttribute('href'); });
});
