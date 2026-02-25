<!-- her we genratre the frontwend of the dash -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<canvas id="industryChart" style="width:500px;height:auto;"></canvas>

<script>
    fetch("fetch.php")
    .then(res=>res.json())
    .then(data =>{
        const labels= data.map(d=>d.month);
        const revenue= data.map(d=>d.revenue);

    const cts = document.getElementById("industryChart");
    const chart = new Chart(cts,{
        type:'line',
        data:{
              labels: labels,
            datasets:[{
                label:"industry revenue",
                data:revenue,
                borderwidth:2
            }]
        }
    })
        })
</script>