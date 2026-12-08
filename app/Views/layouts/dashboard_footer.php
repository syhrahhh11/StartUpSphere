</main>

</div>

<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script>

/*=============================================
  Sidebar Toggle
=============================================*/

const menuBtn = document.getElementById("menu-toggle");

if(menuBtn){

    menuBtn.addEventListener("click",function(){

        document
            .getElementById("sidebar")
            .classList.toggle("hide");

    });

}

</script>

<!-- SweetAlert Library -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Success Popup -->

<?php if(session()->getFlashdata('success')): ?>

<script>

Swal.fire({

    icon:'success',

    title:'Success',

    text:'<?= session()->getFlashdata('success') ?>',

    confirmButtonColor:'#7C3AED'

});

</script>

<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>

<script>

Swal.fire({

    icon:'error',

    title:'Error',

    text:'<?= session()->getFlashdata('error') ?>',

    confirmButtonColor:'#EF4444'

});

</script>

<?php endif; ?>

<!-- Delete Confirmation -->

<script>

document.querySelectorAll('.delete-btn').forEach(button=>{

    button.addEventListener('click',function(e){

        e.preventDefault();

        const url=this.href;

        Swal.fire({

            title:'Delete Startup?',

            text:'This action cannot be undone.',

            icon:'warning',

            showCancelButton:true,

            confirmButtonColor:'#EF4444',

            cancelButtonColor:'#6B7280',

            confirmButtonText:'Yes, Delete',

            cancelButtonText:'Cancel'

        }).then((result)=>{

            if(result.isConfirmed){

                window.location=url;

            }

        });

    });

});

</script>

<script>

document.querySelectorAll('.mentor-delete').forEach(button=>{

button.addEventListener('click',function(e){

e.preventDefault();

const url=this.href;

Swal.fire({

title:'Cancel Mentor Request?',

text:'This request will be removed.',

icon:'warning',

showCancelButton:true,

confirmButtonColor:'#EF4444',

cancelButtonColor:'#6B7280',

confirmButtonText:'Yes, Cancel'

}).then((result)=>{

if(result.isConfirmed){

window.location=url;

}

});

});

});

</script>

</body>

</html>