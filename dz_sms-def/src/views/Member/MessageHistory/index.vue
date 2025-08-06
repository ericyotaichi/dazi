<template src="./template.html"></template>

<script>
import { ExcelExport } from "pikaz-excel-js";
import { GetMessageHistory } from "@/api/message.js";
import DatePicker from "@/components/SMS/DatePicker/index";
import InfoDialog from "@/components/Member/InfoDialog/";
export default {
  name: "MessageHistory",
  components: {
    DatePicker,
    InfoDialog,
    ExcelExport,
  },
  data() {
    return {
      history_data: [],
      page: 1,
      status: "",
      count: 0,
      point: 0,
      error_exist: false,
      data_per_page: 10,
      start_date: new Date(
        new Date().getTime() - 1000 * 60 * 60 * 24 * 30
      ).Format("yyyy-MM-dd"),
      sheet: [
        {
          title: "電話號碼匯出",
          tHeader: ["電話號碼", "最終發送狀態"],
          table: [],
          keys: ["phone", "status"],
          sheetName: "電話號碼匯出",
        },
      ],
    };
  },
  methods: {
    // 上一頁
    PrevPage() {
      this.page == 1 ? "" : (this.page -= 1);
    },
    // 下一頁
    NextPage() {
      this.page == this.total_page ? "" : (this.page += 1);
    },
    // 打開詳細
    OpenInfo(item) {
      this.$refs.InfoDialog.Open(item);
    },
    // 取得訊息最後的狀態
    GetLastMsg(item) {
      let msg = item.MitakeRemark.split(",");
      return msg[msg.length - 1];
    },
    // 讀取發送紀錄
    LoadData() {
      let start_date = this.$route.params.date;
      let end_date = new Date(
        new Date(this.start_date).getTime() + 1000 * 60 * 60 * 24 * 31
      ).Format("yyyy-MM-dd");

      GetMessageHistory(start_date, end_date).then((res) => {
        if (res.code == 200) {
          let tmp_history_data = res.Data;
          tmp_history_data = tmp_history_data.sort(
            (a, b) => parseInt(b.MessageSendID) - parseInt(a.MessageSendID)
          );
          if (this.$route.params.type == "group") {
            tmp_history_data = tmp_history_data.filter((item) => {
              return item.MessageSendGroupID == this.$route.params.id;
            });
          } else {
            tmp_history_data = tmp_history_data.filter((item) => {
              return item.MessageSendID == this.$route.params.id;
            });
          }
          this.history_data = [];
          this.history_data = tmp_history_data;
          this.GetGroupDetail();
        }
      });
    },
    // 取得訊息群組資料
    GetGroupDetail() {
      let status_array = [];
      this.point = 0;
      this.count = 0;

      this.history_data.forEach((item) => {
        this.point += parseInt(item.Point);
        this.count += 1;

        // 取得最後的狀態
        let item_status = this.GetLastMsg(item);

        // 統計寄送狀態
        if (status_array.length == 0) {
          status_array.push({
            status: item_status,
            count: 1,
          });
        } else {
          let exist = -1;
          status_array.forEach((status) => {
            if (status.status == item_status) {
              status.count += 1;
              exist = 1;
            }
          });
          if (exist == -1) {
            status_array.push({
              status: item_status,
              count: 1,
            });
          }
        }
      });

      let status_msg = "";
      status_array.forEach((item, item_index) => {
        status_msg += `${item.status}x${item.count}`;
        item_index == status_array.length - 1 ? "" : (status_msg += ",");
        // 若有訊息尚未送達，則開啟未成功名單下載
        item.status != "已送達⼿機" ? (this.error_exist = true) : "";
      });
      this.status = status_msg;
    },
    // 匯出未成功發送名單
    ExportPhoneNumber() {
      const file_name = this.history_data[0].SendTime + "-未成功發送名單";
      this.sheet[0].title = file_name;
      this.sheet[0].sheetName = file_name;
      this.history_data.forEach((item) => {
        // 檢查號碼重複
        let phone_exist = this.sheet[0].table.filter(
          (record) => record.phone == item.Phone
        );
        // 取得最後狀態
        let status = this.GetLastMsg(item);
        // 若號碼無重複，且最終狀態尚未送達手機則放入未成功發送名單
        if (phone_exist.length <= 0 && status != "已送達⼿機") {
          this.sheet[0].table.push({
            phone: item.Phone,
            status: status,
          });
        }
      });
      this.$refs.ExcelExport.pikaExportExcel();
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "修改密碼 | 大力簡訊 | 商務簡訊平台");
  },
  computed: {
    page_history() {
      return this.history_data.slice(
        this.page * this.data_per_page - this.data_per_page,
        this.page * this.data_per_page
      );
    },
    total_page() {
      return Math.ceil(this.history_data.length / this.data_per_page);
    },
  },
  filters: {
    type(val) {
      return val == "I" ? "儲值入帳" : "花費點數";
    },
  },
};
</script>
