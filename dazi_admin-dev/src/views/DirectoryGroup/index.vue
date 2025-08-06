<template src="./template.html"></template>

<script>
import { GetDirectoryGroupData } from "@/api/member";
import CreateGroupDialog from "@/components/Directory/CreateGroupDialog";
import EditGroupDialog from "@/components/Directory/EditGroupDialog";
import DeleteGroupDialog from "@/components/Directory/DeleteGroupDialog";
import MemberDialog from "@/components/MessageHistory/MemberDialog";
export default {
  name: "DirectoryGroup",
  components: {
    MemberDialog,
    CreateGroupDialog,
    EditGroupDialog,
    DeleteGroupDialog,
  },
  data() {
    return {
      group_data: [],
      loading: false,
      key_word: "",
      headers: [
        { text: "建立時間", value: "NewTime", width: 200 },
        { text: "群組名稱", value: "Title", width: 200 },
        { text: "動作", value: "actions", align: "right" },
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
    // 打開新增通訊錄群組視窗
    OpenCreateGroupDialog() {
      this.$refs.CreateGroupDialog.Open();
    },
    // 打開編輯通訊錄群組視窗
    OpenEdit(item) {
      this.$refs.EditGroupDialog.Open(item);
    },
    // 打開刪除通訊錄群組視窗
    OpenDelete(item) {
      this.$refs.DeleteGroupDialog.Open(item);
    },
    // 變更會員事件
    ChangeMember(item) {
      this.member_data = item;
      this.LoadGroupData();
    },
    // 讀取會員通訊錄群組資料
    LoadGroupData() {
      this.loading = true;
      this.group_data = [];
      GetDirectoryGroupData(this.member_data.MemberID).then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.group_data = res.Data;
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
      let data = JSON.parse(JSON.stringify(this.group_data));
      if (this.key_word != "") {
        data = data.filter((item) => item.Title.indexOf(this.key_word) != -1);
      }
      return data;
    },
  },
};
</script>