class fetch_data {
    //  admins = new admins();
    constructor(admins) {
        this.row = document.getElementById("rowData");
        this.admins = admins;
    }

    fetchData() {
        fetch("/admin/fetch/user", {
            method: "GET",
        })
            .then((res) => res.text())
            .then((html) => {
                this.row.innerHTML = html;
                this.admins.deleteUser();
            });
    }
}

export default fetch_data;