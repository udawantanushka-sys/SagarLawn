// payments.js

document.addEventListener("DOMContentLoaded", () => {
    const paymentsTab = document.getElementById("payments");
  
    paymentsTab.innerHTML = "<p style='padding: 20px;'>Loading payments...</p>";
  
    fetch("get_payments.php")
      .then(response => {
        if (!response.ok) throw new Error("Network response was not ok");
        return response.text();
      })
      .then(data => {
        paymentsTab.innerHTML = data;
      })
      .catch(error => {
        paymentsTab.innerHTML = `<p style="color: red;">Error loading payments: ${error.message}</p>`;
      });
  });
  