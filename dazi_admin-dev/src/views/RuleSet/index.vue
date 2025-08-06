<template src="./template.html"></template>

<script>
import { GetRuleData } from "@/api/rule";
import CreateDialog from "@/components/RuleSet/CreateDialog/index";
import EditDialog from "@/components/RuleSet/EditDialog/index";
import DeleteDialog from "@/components/RuleSet/DeleteDialog/index";
export default {
  name: "RuleSet",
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
        { text: "標題", value: "Title" },
        { text: "點數", value: "Point" },
        { text: "國碼", value: "PreCode" },
        { text: "號碼長度", value: "NumberCount" },
        { text: "英文限定", value: "OnlyEnglish", width: 200 },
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
      rule_data: [],
    };
  },
  methods: {
    // 讀取扣點規則資料
    LoadData() {
      this.rule_data = [];
      this.loading = true;
      GetRuleData().then((res) => {
        this.loading = false;
        if (res.code == 200) {
          this.rule_data = res.Data;
        } else {
          this.$store.commit("SetDialog", {
            content: res.Msg,
            status: true,
          });
        }
      });
    },
    // 開啟新增視窗
    OpenCreate() {
      this.$refs.CreateDialog.Open();
    },
    // 開啟刪除視窗
    OpenDelete(item) {
      this.$refs.DeleteDialog.Open(item);
    },
    // 開啟編輯視窗
    OpenEdit(item) {
      this.$refs.EditDialog.Open(item);
    },
  },
  computed: {
    table_data() {
      let data = JSON.parse(JSON.stringify(this.rule_data));

      if (this.status_filter != "All") {
        data = this.rule_data.filter(
          (item) => item.includeTax == this.status_filter
        );
      }

      if (this.key_word != "") {
        data = data.filter((item) => item.Title.indexOf(this.key_word) != -1);
      }
      return data;
    },
  },
  created() {
    this.LoadData();
  },
};
</script>