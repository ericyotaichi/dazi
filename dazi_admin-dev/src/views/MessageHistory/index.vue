<template src="./template.html"></template>

<script>
import { GetMessageRecordData } from "@/api/member";
import { ExcelExport } from "pikaz-excel-js";
import ContentDialog from "@/components/MessageHistory/ContentDialog";
import MemberDialog from "@/components/MessageHistory/MemberDialog";
export default {
  name: "MessageHistory",
  components: {
    MemberDialog,
    ContentDialog,
    ExcelExport,
  },
  data() {
    return {
      table_data: [],
      loading: false,
      headers: [
        { text: "建立時間", value: "NewTime", width: 200 },
        { text: "發送時間", value: "SendTime", width: 200 },
        { text: "最後更新時間", value: "UpTime", width: 200 },
        { text: "花費點數", value: "Point", width: 100 },
        { text: "說明", value: "MitakeRemark" },
        { text: "收件人電話", value: "Phone" },
        { text: "訊息內容", value: "Content", width: 100 },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
      },
      date_menu: false,
      DateBetween: [
        new Date().addDays(-30).Format("yyyy-MM-dd"),
        new Date().Format("yyyy-MM-dd"),
      ],
      member_data: null,
      sheet: [
        {
          title: "電話號碼匯出",
          tHeader: ["電話號碼"],
          table: [],
          keys: ["phone"],
          sheetName: "電話號碼匯出",
        },
      ],
    };
  },
  methods: {
    // 匯出電話號碼資料
    ExportPhoneNumber() {
      this.sheet[0].title = this.member_data.Nickname + "-電話號碼匯出";
      this.sheet[0].sheetName = this.member_data.Nickname + "-電話號碼匯出";
      this.table_data.forEach((item) => {
        let phone_exist = this.sheet[0].table.filter(
          (record) => record.phone == item.Phone
        );
        if (phone_exist.length <= 0) {
          this.sheet[0].table.push({
            phone: item.Phone,
          });
        }
      });
      this.$refs.ExcelExport.pikaExportExcel();
    },
    // 打開選擇會員視窗
    OpenMemberDialog() {
      this.$refs.MemberDialog.Open();
    },
    // 打開訊息詳細視窗
    OpenContent(item) {
      this.$refs.ContentDialog.Open(item);
    },
    // 更換會員事件
    ChangeMember(item) {
      this.member_data = item;
      this.LoadData();
    },
    // 更改日期區間事件
    ChangeDate() {
      if (this.DateBetween[0] > this.DateBetween[1]) {
        let tmp_date = this.DateBetween[0];
        this.DateBetween[0] = this.DateBetween[1];
        this.DateBetween[1] = tmp_date;
      }
      this.LoadData();
    },
    // 讀取訊息紀錄資料
    LoadData() {
      this.record_data = [];
      this.loading = true;
      const data = {
        DateStart: this.DateBetween[0],
        DateEnd: this.DateBetween[1],
        MemberID: this.member_data.MemberID,
      };
      GetMessageRecordData(data).then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.table_data = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
};
</script>
