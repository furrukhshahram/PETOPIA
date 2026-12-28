document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm))e.preventDefault()}));
document.querySelectorAll('input[type=file][multiple]').forEach(el=>el.addEventListener('change',()=>{const note=el.parentElement.querySelector('.file-note');if(note)note.textContent=el.files.length+' image(s) selected (maximum 5)'}));
