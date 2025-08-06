<template src="./template.html"></template>

<script>
import { GetScheduleData } from "@/api/member";
import DeleteDialog from "@/components/CycleProgram/DeleteDialog";
import ContentDialog from "@/components/CycleProgram/ContentDialog";
import MemberDialog from "@/components/MessageHistory/MemberDialog";
export default {
  name: "DirectoryGroup",
  components: {
    MemberDialog,
    DeleteDialog,
    ContentDialog,
  },
  data() {
    return {
      cycle_data: [],
      loading: false,
      key_word: "",
      headers: [
        { text: "建立時間", value: "NewTime", width: 200 },
        { text: "發送週期", value: "Attr", width: 200 },
        { text: "結束日期", value: "EndDate", width: 150 },
        { text: "電話則數", value: "Phone", width: 100 },
        { text: "簡訊內容", value: "Content" },
        { text: "動作", value: "actions", width: 200 },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
      },
      member_data: null,
      active_group: -1,
    };
  },
  methods: {
    // 打開選擇會員視窗
    OpenMemberDialog() {
      this.$refs.MemberDialog.Open();
    },
    // 打開詳細資訊視窗
    OpenInfo(item) {
      this.$refs.ContentDialog.Open(item);
    },
    // 打開刪除視窗
    OpenDelete(item) {
      this.$refs.DeleteDialog.Open(item);
    },
    // 變更選擇會員事件
    ChangeMember(item) {
      this.member_data = item;
      this.LoadData();
    },
    // 取得發送週期文字
    GetCycleType(item) {
      let week_array = [
        "星期一",
        "星期二",
        "星期三",
        "星期四",
        "星期五",
        "星期六",
        "星期日",
      ];

      if (item.Type == "W") {
        //每週
        if (item.Attr.split(",").length <= 0) {
          //單天
          return "每個" + week_array[item.Attr];
        } else {
          //多天
          let days = item.Attr.split(",");
          let day_1 = parseInt(days[0]);
          let day_2 = parseInt(days[days.length - 1]);
          return "每週" + week_array[day_1 - 1] + "到" + week_array[day_2 - 1];
        }
      } else if (item.Type == "M") {
        //每月
        return "每月" + item.Attr + "日";
      } else if (item.Type == "Y") {
        //每年
        return (
          "每年" +
          item.Attr.split("-")[0] +
          "月" +
          item.Attr.split("-")[1] +
          "日"
        );
      }
    },
    // 讀取訊息資料
    LoadData() {
      this.loading = true;
      this.cycle_data = [];
      GetScheduleData(this.member_data.MemberID).then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.cycle_data = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
  computed: {
    table_data() {
      let data = JSON.parse(JSON.stringify(this.cycle_data));
      if (this.key_word != "") {
        data = data.filter(
          (item) =>
            item.Content.indexOf(this.key_word) != -1 ||
            item.Phone.indexOf(this.key_word) != -1
        );
      }
      return data;
    },
  },
};
</script>