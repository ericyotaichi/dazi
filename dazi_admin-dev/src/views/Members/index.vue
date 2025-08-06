<template src="./template.html"></template>

<script>
import { GetMemberData, UpdateMemberData } from "@/api/member";
import CreateDialog from "@/components/Members/CreateDialog/index";
import EditDialog from "@/components/Members/EditDialog/index";
import DeleteDialog from "@/components/Members/DeleteDialog/index";
import ViewDialog from "@/components/Members/ViewDialog/index";
export default {
  name: "Members",
  components: {
    CreateDialog,
    EditDialog,
    DeleteDialog,
    ViewDialog,
  },
  data() {
    return {
      loading: false,
      status_filter: "All",
      key_word: "",
      headers: [
        { text: "檢視", value: "MemberID", width: 100, align: "center" },
        { text: "姓名", value: "Nickname" },
        { text: "帳號", value: "Account", width: 150 },
        { text: "建立日期", value: "NewTime" },
        { text: "MID驗證", value: "MIDCheck", width: 100 },
        { text: "MID驗證審核", value: "DzCheck", width: 150 },
        { text: "狀態", value: "Status", width: 150 },
        { text: "動作", value: "actions", sortable: false },
      ],
      footer_props: {
        "items-per-page-text": "每頁顯示",
      },
      status_array: [
        {
          label: "已啟用",
          value: "Y",
        },
        {
          label: "已停用",
          value: "N",
        },
      ],
      mid_status_array: [
        {
          label: "已審核",
          value: "Y",
        },
        {
          label: "尚未審核",
          value: "N",
        },
      ],
      member_data: [],
    };
  },
  methods: {
    // 讀取會員資料
    LoadData() {
      this.member_data = [];
      this.loading = true;
      GetMemberData().then((res) => {
        this.loading = false;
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
    // 更新會員啟用狀態
    UpdateStatus(item) {
      let tmp_data = Object.assign({}, item);
      delete tmp_data["MIDCheck"];
      UpdateMemberData(tmp_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功更新使用者",
          });
          this.LoadData();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 更新會員MID驗證審核狀態
    UpdateMIDStatus(item) {
      let tmp_data = Object.assign({}, item);
      delete tmp_data["MIDCheck"];
      UpdateMemberData(tmp_data).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功更新使用者",
          });
          this.LoadData();
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
    // 打開新增會員視窗
    OpenCreate() {
      this.$refs.CreateDialog.Open();
    },
    // 打開刪除會員視窗
    OpenDelete(item) {
      this.$refs.DeleteDialog.Open(item);
    },
    // 打開編輯會員視窗
    OpenEdit(item) {
      this.$refs.EditDialog.Open(item);
    },
    // 打開會員詳細資料視窗
    OpenView(item) {
      this.$refs.ViewDialog.Open(item);
    },
  },
  computed: {
    table_data() {
      let data = JSON.parse(JSON.stringify(this.member_data));
      if (this.status_filter != "All") {
        data = data.filter((item) => item.Status == this.status_filter);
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
  filters: {
    status(val) {
      if (val == "Y") {
        return "已啟用";
      } else if (val == "N") {
        return "已停用";
      } else if (val == "All") {
        return "全部";
      }
    },
    mid_status(val) {
      if (val == "Y") {
        return "已通過";
      } else if (val == "N") {
        return "尚未驗證";
      }
    },
  },
  created() {
    this.LoadData();
  },
};
</script>
