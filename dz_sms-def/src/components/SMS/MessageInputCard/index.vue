<template src="./template.html"></template>

<script>
import InfoDialog from "@/components/SMS/InfoDialog/index";
import CanDialog from "@/components/SMS/CanDialog/index";
import { GetCookie, SetCookie } from "@/common/cookie";
export default {
  name: "MessageInputCard",
  components: {
    CanDialog,
    InfoDialog,
  },
  props: {
    value: {
      require: true,
      type: String,
    },
    info: {
      require: false,
      type: Object,
    },
  },
  data() {
    return {
      message_info: {
        title: "簡訊內容注意事項",
        content:
          '<p id="isPasted">簡訊內容，若要加註連絡電話，請使用全形數字，或是電話號碼中加註分隔符號</p><p>例如：<strong>0935-123-456&nbsp;</strong>或是<strong>&nbsp;</strong>０９３５１２３４５６。</p><p><br></p><p><span style="color: rgb(209, 72, 65);">※發送美國、韓國只接受英文，請勿夾雜其他文字語言，否則將造成亂碼。</span></p><p><span style="color: rgb(209, 72, 65);">※訊息內文只接受純文字 無法使用有圖形的文字，否則簡訊將無法送達。</span></p><p><span style="color: rgb(209, 72, 65);">※發大陸的內容需要審核，請與客服聯繫，避免影響發送品質。</span></p><p><span style="color: rgb(209, 72, 65);">※因應中國大陸限制，長簡訊(超過70字)內容將會被拆開，且接收者無法按照順序接收簡訊。</span></p><p>純英文160個字內扣1點,超過160字,每153字扣1點</p><p>中英文70個字內扣1點,超過70字,每67字扣1點</p><p>※每則訊息限制：<span style="color: rgb(209, 72, 65);">300</span>個字※</p>',
      },
      content_info: {
        MessageCount: 0,
        MessageLong: false,
        MessageUnit: 1,
        OnlyEnglish: false,
      },
    };
  },
  methods: {
    // 打開資訊視窗
    OpenInfoDialog(item) {
      if (this.info != undefined) {
        this.message_info.title = this.info.title;
        this.message_info.content = this.info.content;
      }
      this.$refs.InfoDialog.Open(item);
    },
    // 打開罐頭訊息視窗
    OpenCanDialog() {
      this.$refs.CanDialog.Open();
    },
    // 儲存草稿
    SaveContent() {
      SetCookie("save_content", JSON.stringify(this.value));
      this.$store.commit("SetAlert", {
        icon: "done",
        content: "已成功儲存",
        status: true,
      });
    },
    // 讀取草稿
    LoadContent() {
      const content = GetCookie("save_content");
      if (content == null) {
        this.$store.commit("SetAlert", {
          icon: "warning",
          content: "沒有儲存的草稿",
          status: true,
        });
      } else {
        this.$store.commit("SetAlert", {
          icon: "done",
          content: "已讀取草稿",
          status: true,
        });
        this.ChangeData(this.value + JSON.parse(content));
      }
    },
    // 新增罐頭訊息文字
    AppendMessage(content) {
      this.ChangeData(this.value + content);
    },
    // 更新訊息文字
    ChangeData(val) {
      this.$emit("input", val);
    },
    // 檢查訊息文字中/英文與字數
    CheckContentInfo(val) {
      let ch_pattern = new RegExp("[\u4E00-\u9FA5]+");

      if (ch_pattern.test(val)) {
        //有中文，少於70字扣1點，超過70字每67字扣1點
        if (val.length <= 70) {
          this.content_info = {
            MessageCount: val.length,
            MessageLong: false,
            MessageUnit: 1,
            OnlyEnglish: false,
          };
        } else if (val.length > 70) {
          this.content_info = {
            MessageCount: val.length,
            MessageLong: true,
            MessageUnit: Math.ceil(val.length / 67),
            OnlyEnglish: false,
          };
        }
      } else {
        //只有英數字，少於160字扣1點，超過160字每153字扣1點
        if (val.length <= 160) {
          this.content_info = {
            MessageCount: val.length,
            MessageLong: false,
            MessageUnit: 1,
            OnlyEnglish: true,
          };
        } else if (val.length > 160) {
          this.content_info = {
            MessageCount: val.length,
            MessageLong: true,
            MessageUnit: Math.ceil(val.length / 153),
            OnlyEnglish: true,
          };
        }
      }
    },
  },
  filters: {
    LongMessage(val) {
      return val ? "長訊息" : "短訊息";
    },
    EnglishCheck(val) {
      return val ? "是" : "否";
    },
  },
};
</script>