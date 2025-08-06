<template src="./template.html"></template>
<script>
export default {
  name: "InfoCycleDialog",
  data() {
    return {
      dialog: false,
      start_date: "",
      end_date: "",
      time: "",
      content: "",
      amount: 0,
      cost: 0,
      cycle_setting: {},
      phone: "",
    };
  },
  methods: {
    // 開啟視窗
    Open(item) {
      this.content = item.Content;
      this.time = item.Time;
      this.phone = item.Phone;
      this.amount = item.Phone.split(",").length;
      this.start_date = item.NewTime.slice(0, 10);
      this.end_date = item.EndDate;
      this.cycle_setting = this.GetCycleFormat(item.Type, item.Attr);
      this.dialog = true;
    },
    // 取得簡訊週期性類型文字
    GetCycleFormat(type, val) {
      let week_array = [
        "星期一",
        "星期二",
        "星期三",
        "星期四",
        "星期五",
        "星期六",
        "星期日",
      ];

      switch (type) {
        case "W": {
          let schedule_text = "";
          let val_array = val.split(",");
          if (val_array.length <= 1) {
            schedule_text = week_array[parseInt(val) - 1];
          } else {
            schedule_text = week_array[parseInt(val_array[0]) - 1];
            schedule_text += "到";
            schedule_text +=
              week_array[parseInt(val_array[val_array.length - 1]) - 1];
          }
          return schedule_text;
        }
        case "M":
          return "每個月" + val + "號";
        case "Y":
          return "每年" + val.split("-")[0] + "月" + val.split("-")[1] + "日";
      }
    },
  },
};
</script>