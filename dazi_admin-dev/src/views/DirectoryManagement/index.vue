<template src="./template.html"></template>

<script>
import { GetDirectoryGroupData, GetContactInfoData } from "@/api/member";
import CreateContactDialog from "@/components/Directory/CreateContactDialog";
import EditContactDialog from "@/components/Directory/EditContactDialog";
import DeleteContactDialog from "@/components/Directory/DeleteContactDialog";
import MemberDialog from "@/components/MessageHistory/MemberDialog";
export default {
  name: "DirectoryManagement",
  components: {
    MemberDialog,
    CreateContactDialog,
    EditContactDialog,
    DeleteContactDialog,
  },
  data() {
    return {
      group_data: [],
      contact_data: [],
      loading: false,
      key_word: "",
      headers: [
        { text: "建立時間", value: "NewTime", width: 200 },
        { text: "姓名", value: "Name", width: 200 },
        { text: "說明", value: "Mark" },
        { text: "電話", value: "Phone" },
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
    // 打開新增聯絡人視窗
    OpenCreateContactDialog() {
      this.$refs.CreateContactDialog.Open();
    },
    // 打開編輯聯絡人視窗
    OpenEdit(item) {
      this.$refs.EditContactDialog.Open(item);
    },
    // 打開刪除聯絡人視窗
    OpenDelete(item) {
      this.$refs.DeleteContactDialog.Open(item);
    },
    // 變更選擇會員事件
    ChangeMember(item) {
      this.active_group = -1;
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
          // 若沒有選取任何群組，則設定選取第一個群組
          if (this.active_group == -1) {
            this.active_group = this.group_data[0].ContactGroupID;
          }
          this.LoadContactData();
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 讀取通訊錄群組中的聯絡人資料
    LoadContactData() {
      this.loading = true;
      this.contact_data = [];
      GetContactInfoData(this.active_group).then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.contact_data = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
  watch: {
    active_group() {
      this.LoadContactData();
    },
  },
  computed: {
    table_data() {
      let data = JSON.parse(JSON.stringify(this.contact_data));
      if (this.key_word != "") {
        data = data.filter(
          (item) =>
            item.Name.indexOf(this.key_word) != -1 ||
            item.Phone.indexOf(this.key_word) != -1 ||
            item.Mark.indexOf(this.key_word) != -1
        );
      }
      return data;
    },
    group_title() {
      if (this.active_group == -1 || this.group_data.length <= 0) {
        return "";
      } else {
        let group = this.group_data.filter(
          (item) => item.ContactGroupID == this.active_group
        );
        return group.length <= 0 ? "" : group[0].Title;
      }
    },
  },
};
</script>