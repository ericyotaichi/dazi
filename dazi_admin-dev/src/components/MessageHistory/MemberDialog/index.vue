<template src="./template.html"></template>

<script>
import { GetMemberData } from "@/api/member";
export default {
  name: "MemberDialog",
  data() {
    return {
      dialog: false,
      member_data: [],
      key_word: "",
      active_member: null,
      active_status: "ALL",
      status_array: [
        {
          label: "全部",
          value: "ALL",
        },
        {
          label: "已啟用",
          value: "Y",
        },
        {
          label: "已停用",
          value: "N",
        },
      ],
    };
  },
  methods: {
    // 開啟視窗
    Open() {
      this.dialog = true;
      this.LoadMemberData();
    },
    // 選取會員，返回會員資料至父組件
    Submit() {
      if (this.active_member == null) {
        this.dialog = false;
      } else {
        const member_data = this.member_data.filter(
          (item) => item.MemberID == this.active_member
        )[0];
        this.$emit("change-member", member_data);
        this.dialog = false;
      }
    },
    // 讀取會員資料
    LoadMemberData() {
      this.member_data = [];
      GetMemberData().then((res) => {
        if (res.code == 200) {
          this.member_data = res.Data;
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
    filter_member_data() {
      let data = JSON.parse(JSON.stringify(this.member_data));
      if (this.active_status != "ALL") {
        data = data.filter((item) => item.Status == this.active_status);
      }
      if (this.key_word != "") {
        data = data.filter((item) => {
          if (
            item.Nickname != null &&
            item.Nickname.indexOf(this.key_word) != -1
          ) {
            return item;
          } else if (
            item.Phone != null &&
            item.Phone.indexOf(this.key_word) != -1
          ) {
            return item;
          } else if (
            item.Account != null &&
            item.Account.indexOf(this.key_word) != -1
          ) {
            return item;
          } else if (
            item.Email != null &&
            item.Email.indexOf(this.key_word) != -1
          ) {
            return item;
          }
        });
      }
      return data;
    },
  },
};
</script>