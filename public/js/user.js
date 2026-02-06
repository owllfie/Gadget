document.addEventListener("DOMContentLoaded", function () {
    const tableBody = document.getElementById("userBody");
    const paginateu = document.getElementById("userPaginate");

    if (!tableBody || !paginateu) { return; };
    
    fetch("/api/user")
        .then(response => {
            if (!response.ok) throw new Error("Gagal memuat data user");
            return response.json();
        })
        .then(data => {
            renderPagination(data, 5);
        })
        .catch(error => {
            console.error("Error:", error);
            tableBody.innerHTML = "<tr><td colspan='7'>Gagal memuat data</td></tr>"; 
        });

    function renderPagination(data, rowsPerPage = 5) {
        let currentPage = 1;
        const totalPages = Math.ceil(data.length / rowsPerPage);

        function displayList(page) {
            tableBody.innerHTML = "";

            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            const paginatedItems = data.slice(start, end);

            paginatedItems.forEach((user, index) => {
                const row = document.createElement("tr");

                row.innerHTML = `
                    <td>${start + index + 1}</td>
                    <td>${user.username}</td>
                    <td>${user.email}</td>
                    <td><a href="/promote/${user.id}"><button class="btn btn-danger">Promote</button></a></td>
                    <td><a href="/delete/${user.id}"><button class="btn btn-danger">Delete</button></a></td>
                `;
                tableBody.appendChild(row);
            });
        }

        function setupPagination() {
            paginateu.innerHTML = "";

            const ul = document.createElement("ul");
            ul.classList.add("pagination");

            // Previous Button
            const prevLi = document.createElement("li");
            prevLi.classList.add("page-item");
            if (currentPage === 1) prevLi.classList.add("disabled");
            
            const prevLink = document.createElement("a");
            prevLink.innerHTML = "&laquo;"; // Left angle quote
            prevLink.classList.add("page-link");
            prevLink.href = "#";
            prevLink.addEventListener("click", (e) => {
                e.preventDefault();
                if (currentPage > 1) {
                    currentPage--;
                    changePage(currentPage);
                }
            });
            prevLi.appendChild(prevLink);
            ul.appendChild(prevLi);

            // Page Numbers
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement("li");
                li.classList.add("page-item");
                if (i === currentPage) li.classList.add("active");
                
                const link = document.createElement("a");
                link.innerText = i;
                link.classList.add("page-link");
                link.href = "#";

                link.addEventListener("click", (e) => {
                    e.preventDefault();
                    if (currentPage !== i) {
                        currentPage = i;
                        changePage(currentPage);
                    }
                });

                li.appendChild(link);
                ul.appendChild(li);
            }

            // Next Button
            const nextLi = document.createElement("li");
            nextLi.classList.add("page-item");
            if (currentPage === totalPages) nextLi.classList.add("disabled");

            const nextLink = document.createElement("a");
            nextLink.innerHTML = "&raquo;"; // Right angle quote
            nextLink.classList.add("page-link");
            nextLink.href = "#";
            nextLink.addEventListener("click", (e) => {
                e.preventDefault();
                if (currentPage < totalPages) {
                    currentPage++;
                    changePage(currentPage);
                }
            });
            nextLi.appendChild(nextLink);
            ul.appendChild(nextLi);

            paginateu.appendChild(ul);
        }

        function changePage(page) {
            displayList(page);
            setupPagination(); // Re-render pagination to update active/disabled states
        }

        displayList(currentPage);
        setupPagination();
    }
});