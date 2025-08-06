<template src="./template.html"></template>

<script>
import { UpdateMemberPointAlert, GetMemberInfo } from "@/api/member";
export default {
  name: "SetNotify",
  data() {
    return {
      status: false,
      points: 0,
    };
  },
  methods: {
    // 讀取目前通知設定
    LoadData() {
      GetMemberInfo().then((res) => {
        if (res.code == 200) {
          this.points = res.Data.PointAlert;
          this.points == 0 ? (this.status = false) : (this.status = true);
        }
      });
    },
    // 更新資料
    UpdateData() {
      this.status ? "" : (this.points = 0);

      UpdateMemberPointAlert(this.points).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "更新成功",
            content: "已設定點數不足通知",
            status: true,
          });
          this.LoadData();
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "點數不足通知設定 | 大力簡訊 | 商務簡訊平台");
  },
  computed: {
    status_title() {
      return this.status ? "已開啟通知" : "已停用通知";
    },
  },
};
</script>
