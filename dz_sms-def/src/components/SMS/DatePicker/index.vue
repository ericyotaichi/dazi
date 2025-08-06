<template src="./template.html"></template>

<script>
export default {
  name: "DatePicker",
  props: {
    value: {
      require: true,
    },
  },
  data() {
    return {
      year: 2021,
      month: 1,
      day: 1,
      date_array: [],
      status: false,
      year_list: [],
    };
  },
  methods: {
    getDayOfWeek(dayValue) {
      this.date_array = [];
      var date = new Date(Date.parse(dayValue));
      date.setDate(1);
      this.month = date.getMonth() + 1;
      this.year = date.getFullYear();
      this.day = new Date(Date.parse(dayValue)).getDate();
      var today = new Array(0, 1, 2, 3, 4, 5, 6);
      let day_count = new Date(
        date.getFullYear(),
        date.getMonth() + 1,
        0
      ).getDate();
      let first_day = today[date.getDay()];

      if (first_day != 0) {
        for (let i = 0; i < first_day; i++) {
          this.date_array.push("");
        }
      }
      for (let i = 0; i < day_count; i++) {
        this.date_array.push(i + 1);
      }
    },
    ActiveDay(week, day) {
      return this.day == this.date_array[week * 7 - 7 + day]
        ? "bg-blue-500 text-white"
        : "text-gray-600";
    },
    PrevMonth() {
      if (this.month == 1) {
        this.month = 12;
        this.year -= 1;
        this.day = 1;
      } else {
        this.month -= 1;
        this.day = 1;
      }
      this.getDayOfWeek(this.year + "-" + this.month + "-" + this.day);
    },
    NextMonth() {
      if (this.month == 12) {
        this.month = 1;
        this.year += 1;
        this.day = 1;
      } else {
        this.month += 1;
        this.day = 1;
      }
      this.getDayOfWeek(this.year + "-" + this.month + "-" + this.day);
    },
    ChangeYear() {
      this.getDayOfWeek(this.year + "-" + this.month + "-" + this.day);
    },
    clickHidden(eve) {
      if (!eve.target.classList.contains("date_picker")) this.status = false;
    },
  },
  watch: {
    year() {
      this.$emit("input", this.year + "/" + this.month + "/" + this.day);
    },
    month() {
      this.$emit("input", this.year + "/" + this.month + "/" + this.day);
    },
    day() {
      this.$emit("input", this.year + "/" + this.month + "/" + this.day);
    },
    value() {
      this.getDayOfWeek(new Date(this.value));
    },
  },
  created() {
    let start_year = 1911;
    let end_year = parseInt(new Date().Format("yyyy")) + 10;
    this.year_list = [];
    for (let i = start_year; i <= end_year; i++) {
      this.year_list.push(i);
    }
    this.getDayOfWeek(new Date(this.value));
    document.addEventListener("click", this.clickHidden);
  },
  filters: {
    month_convert(val) {
      var months = new Array(
        "一月",
        "二月",
        "三月",
        "四月",
        "五月",
        "六月",
        "七月",
        "八月",
        "九月",
        "十月",
        "十一月",
        "十二月"
      );
      return months[val - 1];
    },
  },
};
</script>