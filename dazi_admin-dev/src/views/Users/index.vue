<template src="./template.html"></template>

<script>
import { GetAdminUserData } from "@/api/account";
import CreateDialog from "@/components/Users/CreateDialog/";
import EditDialog from "@/components/Users/EditDialog/";
import DeleteDialog from "@/components/Users/DeleteDialog/";
export default {
  name: "Users",
  components: {
    CreateDialog,
    EditDialog,
    DeleteDialog,
  },
  data() {
    return {
      loading: false,
      status_filter: "All",
      key_word: "",
      headers: [
        { text: "建立日期", value: "NewTime", width: 200 },
        { text: "姓名", value: "Nickname" },
        { text: "帳號", value: "Account" },
        { text: "狀態", value: "Status", width: 200 },
        { text: "動作", value: "actions", sortable: false, align: "right" },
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
      user_data: [],
    };
  },
  methods: {
    // 讀取管理員帳號資料
    LoadData() {
      this.loading = true;
      GetAdminUserData().then((res) => {
        if (res.code == 200) {
          this.loading = false;
          this.user_data = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 打開新增管理員帳號視窗
    OpenCreate() {
      this.$refs.CreateDialog.Open();
    },
    // 打開編輯管理員帳號視窗
    OpenEdit(item) {
      this.$refs.EditDialog.Open(item);
    },
    // 打開刪除管理員帳號視窗
    OpenDelete(item) {
      this.$refs.DeleteDialog.Open(item);
    },
  },
  created() {
    this.LoadData();
  },
};
</script>
