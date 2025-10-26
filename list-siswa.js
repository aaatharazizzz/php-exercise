var edit_popup = document.getElementById("edit-popup");
var edit_form = document.getElementById("edit-form");
var edit_id = document.getElementById("edit-id");
var edit_nama = document.getElementById("edit-nama");
var edit_alamat = document.getElementById("edit-alamat");
var edit_kelamin_l = document.getElementById("edit-kelamin-l");
var edit_kelamin_p = document.getElementById("edit-kelamin-p");
var edit_agama = document.getElementById("edit-agama");
var delete_id = document.getElementById("delete-id");
var delete_message = document.getElementById("delete-message");

function start_edit_popup(id) {
    edit_id.value = id;
    var nama_cell = document.getElementById("siswa-row-" + id + "-nama");
    var alamat_cell = document.getElementById("siswa-row-" + id + "-alamat");
    var kelamin_cell = document.getElementById("siswa-row-" + id + "-kelamin");
    var agama_cell = document.getElementById("siswa-row-" + id + "-agama");
    edit_nama.value = nama_cell.innerText;
    edit_alamat.value = alamat_cell.innerText;
    if(kelamin_cell.innerText == "P") {
        edit_kelamin_p.checked = true;
    } else if(kelamin_cell.innerText == "L") {
        edit_kelamin_l.checked = true;
    }
    var edit_agama_options = edit_agama.getElementsByTagName("option");
    for(var i = 0; i < edit_agama_options.length; i++) {
        if(edit_agama_options[i].innerText == agama_cell.innerText) {
            edit_agama.value = edit_agama_options[i].value;
        }
    }
    var edit_modal = new bootstrap.Modal(document.getElementById("edit-modal"), {});
    edit_modal.show();
}

function start_delete_popup(id) {
    delete_id.value = id;
    delete_message.innerText = "Apakah yakin ingin menghapus data siswa dengan ID " + id + "?";
    var delete_modal = new bootstrap.Modal(document.getElementById("delete-modal"), {});
    delete_modal.show();
}