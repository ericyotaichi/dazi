<template src="./template.html"></template>

<script>
import { GetMessageHistory } from "@/api/message";
import DatePicker from "@/components/SMS/DatePicker/index";
import InfoDialog from "@/components/Member/InfoDialog/";
export default {
  name: "MessageHistoryList",
  components: {
    DatePicker,
    InfoDialog,
  },
  data() {
    return {
      history_data: [],
      page: 1,
      data_per_page: 10,
      start_date: new Date(
        new Date().getTime() - 1000 * 60 * 60 * 24 * 5
      ).Format("yyyy-MM-dd"),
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
    // 開啟群組詳細
    OpenInfo(item) {
      //   this.$refs.InfoDialog.Open(item)
      if (item.Type == "group") {
        this.$router.push(
          `/member/message_history/group/${
            item.MessageSendGroupID
          }/${item.SendTime.slice(0, 10)}`
        );
      } else {
        this.$router.push(
          `/member/message_history/normal/${
            item.MessageSendID
          }/${item.SendTime.slice(0, 10)}`
        );
      }
    },
    // 取得訊息最後狀態文字
    GetLastMsg(item) {
      let msg = "";
      item.Status.forEach((status_item, item_index) => {
        msg += status_item.Status + "x" + status_item.Count;
        item_index == item.Status.length - 1 ? "" : (msg += ",");
      });
      return msg;
    },
    // 讀取會員發送紀錄
    LoadData() {
      this.history_data = [];
      let group = [];

      let start_date = new Date(this.start_date).Format("yyyy-MM-dd");
      let end_date = new Date(
        new Date(this.start_date).getTime() + 1000 * 60 * 60 * 24 * 5
      ).Format("yyyy-MM-dd");

      GetMessageHistory(start_date, end_date).then((res) => {
        if (res.code == 200) {
          let tmp_history_data = res.Data;
          tmp_history_data = tmp_history_data.sort(
            (a, b) => parseInt(b.MessageSendID) - parseInt(a.MessageSendID)
          );

          tmp_history_data.forEach((item) => {
            if (item.MessageSendGroupID != "0") {
              group = this.MessageAdvGroupHandler(group, item);
            } else {
              group = this.MessageGroupHandler(group, item);
            }
          });
          group = group.sort((a, b) => {
            return new Date(b.SendTime) - new Date(a.SendTime);
          });
          this.history_data = group;
        }
      });
    },
    // 處理使用excel批次發送的訊息
    MessageAdvGroupHandler(group, item) {
      let group_index = -1;
      // 檢查群組是否存在
      group.forEach((group_item, group_item_index) => {
        if (group_item.MessageSendGroupID == item.MessageSendGroupID) {
          group_index = group_item_index;
        }
      });

      // 取得訊息最後的狀態
      let status = this.GetLastStatus(item);

      //目前沒有符合的群組，新增一個
      if (group_index == -1) {
        group.push({
          MessageSendID: -1,
          MessageSendGroupID: item.MessageSendGroupID,
          Count: 1, //訊息總數量
          Status: [
            {
              Status: status, //狀態
              Count: 1, //符合狀態的訊息數量
            },
          ],
          Point: parseInt(item.Point), //花費點數
          SendTime: item.SendTime, //發送時間
          Type: "group", //群組類型，group為excel批次發送 normal為一般發送
        });
      } else {
        group[group_index].Count += 1;
        group[group_index].Point += parseInt(item.Point);
        group[group_index].Status = this.SetStatusData(
          group[group_index].Status,
          status
        );
      }
      return group;
    },
    // 處理一般發送訊息
    MessageGroupHandler(group, item) {
      let group_index = -1;
      // 檢查有無同一批次發送的群組
      group.forEach((group_item, group_item_index) => {
        if (group_item.MessageSendID == item.MessageSendID) {
          group_index = group_item_index;
        }
      });
      // 取得訊息最終狀態
      let status = this.GetLastStatus(item);

      //目前沒有符合的群組，新增一個
      if (group_index == -1) {
        group.push({
          MessageSendID: item.MessageSendID, //一般發送群組ID
          MessageSendGroupID: -1, //進階發送群組ID
          Count: 1, //訊息總數量
          Status: [
            {
              Status: status, //狀態
              Count: 1, //符合狀態的訊息數量
            },
          ],
          Point: parseInt(item.Point), //花費點數
          SendTime: item.SendTime, //發送時間
          NewTime: item.NewTime, //建立時間
          Type: "normal", //群組類型，group為excel批次發送 normal為一般發送
        });
      } else {
        group[group_index].Count += 1;
        group[group_index].Point += parseInt(item.Point);
        group[group_index].Status = this.SetStatusData(
          group[group_index].Status,
          status
        );
      }
      return group;
    },
    // 處理群組訊息狀態統計
    SetStatusData(status_group, status) {
      let status_index = -1;
      status_group.forEach((item, item_index) => {
        if (item.Status == status) {
          status_index = item_index;
        }
      });
      if (status_index == -1) {
        status_group.push({
          Status: status,
          Count: 1,
        });
      } else {
        status_group[status_index].Count += 1;
      }
      return status_group;
    },
    // 取得訊息最後狀態
    GetLastStatus(item) {
      let status = item.MitakeRemark.split(",");
      status = status[status.length - 1];
      if (item.Status == "C") {
        status = "已取消";
      }
      return status;
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "訊息發送紀錄 | 大力簡訊 | 商務簡訊平台");
  },
  watch: {
    start_date() {
      this.LoadData();
    },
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
