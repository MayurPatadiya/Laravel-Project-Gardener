// Wait for the DOM to be fully loaded before running scripts
document.addEventListener("DOMContentLoaded", function () {
    // --- Chart initialization ---
    const ctx = document.getElementById("revenueChart");
    if (ctx) {
        new Chart(ctx.getContext("2d"), {
            type: "line",
            data: {
                labels: [
                    "Jan",
                    "Feb",
                    "Mar",
                    "Apr",
                    "May",
                    "Jun",
                    "Jul",
                    "Aug",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dec",
                ],
                datasets: [
                    {
                        label: "Monthly Revenue ($)",
                        data: [
                            8500, 10200, 9800, 11200, 12500, 13400, 14200,
                            13800, 15600, 14800, 16200, 17500,
                        ],
                        borderColor: "#2e7d32",
                        backgroundColor: "rgba(46, 125, 50, 0.1)",
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: "top",
                    },
                    tooltip: {
                        mode: "index",
                        intersect: false,
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                        },
                        ticks: {
                            callback: function (value) {
                                return "$" + value.toLocaleString();
                            },
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });
    }

    // --- Chart period buttons ---
    document.querySelectorAll(".chart-btn").forEach((button) => {
        button.addEventListener("click", function () {
            document.querySelectorAll(".chart-btn").forEach((btn) => {
                btn.classList.remove("active");
            });
            this.classList.add("active");

            // In a real app, this would update the chart data
            // Using Swal for a non-blocking notification
            Swal.fire({
                text: `Switching to ${this.textContent} view`,
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
            });
        });
    });

    // --- Quick actions functionality ---
    document.querySelectorAll(".action-card").forEach((card) => {
        card.addEventListener("click", function () {
            const actionName = this.querySelector(".action-title").textContent;

            // Using Swal for a non-blocking notification
            Swal.fire({
                title: "Quick Action",
                text: `Opening ${actionName}`,
                icon: "info",
                confirmButtonColor: "#2e7d32",
            });
        });
    });
});
