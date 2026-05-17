
function konfirmasiHapus(){
return confirm('Yakin ingin menghapus data ini?');
}
function fallbackLogout(e){
    // kalau Bootstrap gagal load → pakai confirm biasa
    if(typeof bootstrap === "undefined"){
        return confirm("Yakin ingin keluar dari akun?");
    }
}
function konfirmasiHapus(){
    return confirm("Yakin ingin menghapus data ini?");
}
