// Mendapatkan tanggal saat ini
const currentDate = new Date();

// Mendapatkan bulan saat ini (0-11, jadi kita tambahkan 1 untuk menyesuaikan)
const currentMonth = currentDate.getMonth() + 1;

// Mendapatkan tahun saat ini
const currentYear = currentDate.getFullYear();

// Mendapatkan tanggal besok
const tomorrow = new Date();
tomorrow.setDate(currentDate.getDate() + 1);
const tomorrowDate = tomorrow.getDate();
const tomorrowMonth = tomorrow.getMonth() + 1;
const tomorrowYear = tomorrow.getFullYear();

// Format tanggal sesuai dengan contoh yang Anda berikan (Mar 12, 2019 - Apr 10, 2019)
const formatDate = (date) => {
    const monthNames = [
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
    ];
    const monthIndex = date.getMonth();
    const year = date.getFullYear();
    return `${monthNames[monthIndex]} ${date.getDate()}, ${year}`;
};

// Tampilkan tanggal dinamis pada elemen dengan id "dynamic-date"
const dynamicDateElement = document.getElementById("dynamic-date");
dynamicDateElement.textContent = `${formatDate(currentDate)} - ${formatDate(
    tomorrow
)}`;
