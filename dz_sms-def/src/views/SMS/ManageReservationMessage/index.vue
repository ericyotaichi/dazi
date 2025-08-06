<template src="./template.html"></template>

<script>
import { GetReservedMessage } from "@/api/message";
import CancelReservationDialog from "@/components/ManageSMS/CancelReservationDialog";
import InfoReservationDialog from "@/components/ManageSMS/InfoReservationDialog";
export default {
  name: "ManageReservationMessage",
  components: {
    CancelReservationDialog,
    InfoReservationDialog,
  },
  data() {
    return {
      reservation_data: [],
      active_id: -1,
    };
  },
  methods: {
    // 開啟詳細視窗
    OpenInfoDialog(item) {
      this.active_id = item.id;
      this.$refs.InfoReservationDialog.Open(item);
    },
    // 開啟取消視窗
    OpenCancelDialog(item) {
      this.$refs.CancelReservationDialog.Open(item.list);
    },
    // 讀取預約簡訊資料
    LoadData() {
      this.reservation_data = [];
      GetReservedMessage().then((res) => {
        if (res.code == 200) {
          let tmp_reservation_data = res.Data;
          Object.keys(tmp_reservation_data).forEach((result_data, id_key) => {
            if (result_data == "0") {
              //一般簡訊預約
              this.FormatNormalMessage(
                tmp_reservation_data[result_data],
                id_key
              );
            } else {
              //進階參數預約
              this.FormatAdvMessage(tmp_reservation_data[result_data], id_key);
            }
          });
          // 依照發送時間排序
          this.reservation_data.sort((a, b) => {
            return new Date(a.send_time) - new Date(b.send_time);
          });
          // 預設選取第一個預約
          this.reservation_data.length <= 0
            ? ""
            : (this.active_id = this.reservation_data[0].id);
        }
      });
    },
    // 整理進階參數預約格式
    FormatAdvMessage(group, id_key) {
      let first_key = Object.keys(group)[0];
      let group_obj = {
        id: "ADV" + id_key,
        send_time: group[first_key][0].SendTime,
        status: group[first_key][0].MitakeRemark,
        type: "adv",
        count: Object.keys(group).length,
        content: group[first_key][0].Content,
        list: [],
      };
      Object.keys(group).forEach((item) => {
        group_obj.list.push(group[item][0]);
      });
      this.reservation_data.push(group_obj);
    },
    // 整理一般簡訊預約格式
    FormatNormalMessage(group_array, id_key) {
      Object.keys(group_array).forEach((item, item_index) => {
        let group = group_array[item];
        let group_obj = {
          id: "N" + id_key.toString() + item_index.toString(),
          send_time: group[0].SendTime,
          status: group[0].MitakeRemark,
          type: "normal",
          count: group.length,
          content: group[0].Content,
          list: group,
        };
        this.reservation_data.push(group_obj);
      });
    },
  },
  created() {
    this.LoadData();
    this.$PageInit(this, "預約簡訊管理 | 大力簡訊 | 商務簡訊平台");
  },
  computed: {
    active_data() {
      return this.active_id == -1
        ? null
        : this.reservation_data.filter((item) => item.id == this.active_id)[0];
    },
  },
};
</script>
