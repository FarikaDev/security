</div>
</div>

<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <script>document.write(new Date().getFullYear())</script> © PT. Farika Riau Perkasa.
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    Design & Develop by IT Department</a>
                </div>
            </div>
        </div>
    </div>
</footer>
</div>
</div>
<script src="<?= base_url('assets') ?>/js/app.js"></script>
<script type="text/javascript">
    const showTime = () => {
        const today = new Date();
        let hour = today.getHours();
        let minute = today.getMinutes();
        let second = today.getSeconds();
        const day = today.getDay();
        const date = today.getDate();
        const month = today.getMonth();
        const year = today.getFullYear();
        const arrDay = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const arrMonth = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        const currDay = arrDay[day];
        const currMonth = arrMonth[month];
        
        let session = "AM";

        if(hour >+ 12){
            session = "PM";
        }

        if(hour > 12){
            hour -= 12;
        }
        if(hour < 10){
            hour = "0" + hour;
        }
        if(minute < 10){
            minute = "0" + minute;
        }
        if(second < 10){
            second = "0" + second;
        }

        let time = hour + ":" + minute + ":" + second + " " + session;

        const currDate = `${currDay}, ${date} ${currMonth} ${year} - ${time}`;

        $('#containerClock').html(currDate);

        setTimeout(showTime, 1000);
    }

    showTime();
</script>
</body>
</html>