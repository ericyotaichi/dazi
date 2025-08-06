<template src="./template.html"></template>

<script>
import { GetScheduleMessage } from "@/api/message";
import CancelCycleDialog from "@/components/ManageSMS/CancelCycleDialog";
import InfoCycleDialog from "@/components/ManageSMS/InfoCycleDialog/index";
export default {
  name: "ManageCycleMessage",
  components: {
    CancelCycleDialog,
    InfoCycleDialog,
  },
  data() {
    return {
      cycle_data: [],
    };
  },
  methods: {
    // 打開詳細資料
    OpenInfoDialog(item) {
      this.$refs.InfoCycleDialog.Open(item);
    },
    // 打開取消視窗
    OpenCancelDialog(item) {
      this.$refs.CancelCycleDialog.Open(item);
    },
    // 讀取週期性簡訊資料
    LoadData() {
      this.cycle_data = [];
      GetScheduleMessage().then((res) => {
        if (res.code == 200) {
          this.cycle_data = res.Data;
        }
      });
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
  created() {
    this.LoadData();
    this.$PageInit(this, "週期性簡訊管理 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
