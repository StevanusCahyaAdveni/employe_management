<div class="card shadow p-2 mb-1">
    <center>
        <h4 class="text-capitalize mb-0">hello, <?= $_SESSION['admin']['fullname'] ?>👋</h4>
    </center>
</div>
<div class="row g-1">
    <div class="col-md-7">
        <div class="card shadow p-2 mb-1 h-100">
            <center>
                <h6 class="mb-0"><?= date('d F Y') ?></h6>
                <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                    <h1 id="jam" class="mb-0"></h1>
                </div>
                <script>
                    function updateClock() {
                        const now = new Date();
                        const hours = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const seconds = String(now.getSeconds()).padStart(2, '0');
                        document.getElementById('jam').textContent = hours + ':' + minutes + ':' + seconds;
                    }
                    updateClock();
                    setInterval(updateClock, 1000);
                </script>
            </center>
        </div>
    </div>
    <?php
        $query = "SELECT * FROM presences WHERE user_id = ? ORDER BY created_at DESC LIMIT 1";
        $getpresences = querySecure($con, $query, [$_SESSION['admin']['id']], "s");
        if ($getpresences) {
            $presencesData = mysqli_fetch_assoc($getpresences);
        }
    ?>
    <div class="col-md-5">
        <div class="card shadow p-2 mb-1 h-100">
            <a href="?hal=users_presences" class="stretched-link"></a>
            <center>
                <?php if(isset($presencesData)){?>
                    <?php if($presencesData['tipe'] != 'Datang'){ ?>
                        <h1 class="text-success m-0"><i class="bi bi-box-arrow-in-left"></i></h1>
                        <h4 class="m-0">Absen Datang</h4>
                    <?php }else{ ?>
                        <h1 class="text-danger m-0"><i class="bi bi-box-arrow-in-right"></i></h1>
                        <h4 class="m-0">Absen Pulang</h4>
                    <?php } ?>
                <?php }else{?>
                    <h1 class="text-success m-0"><i class="bi bi-box-arrow-in-left"></i></h1>
                        <h4 class="m-0">Absen Datang</h4>
                <?php }?>
            </center>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card shadow mb-0 p-2">
            <center>
                <h1><i class="bi bi-calendar-event"></i></h1>
                <h4 class="m-0">Leave Permission</h4>
                <a href="?hal=users_leave-permission" class="stretched-link"></a>
            </center>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card shadow mb-0 p-2">
            <center>
                <h1><i class="bi bi-calendar-check"></i></h1>
                <h4 class="m-0">Leave Without Permission</h4>
                <a href="?hal=users_leave-without-permission" class="stretched-link"></a>
            </center>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card shadow mb-0 p-2">
            <center>
                <h1><i class="bi bi-clipboard-pulse"></i></h1>
                <h4 class="m-0">Izin Sakit</h4>
                <a href="?hal=users_izin-sakit" class="stretched-link"></a>
            </center>
        </div>
    </div>
</div>
<br>