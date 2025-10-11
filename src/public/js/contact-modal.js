document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modal'); // モーダル
    const closeModalButton = document.getElementById('closeModal'); // クローズボタン
    const showDetailsButtons = document.querySelectorAll('.button__detail'); // 詳細ボタン

    // 詳細ボタンがクリックされたときにモーダルを表示
    showDetailsButtons.forEach(button => {
        button.addEventListener('click', function () {
            const contactId = this.getAttribute('data-id');

            // モーダルに詳細情報をセット
            document.getElementById('modal-name').textContent = this.getAttribute('data-name');
            document.getElementById('modal-gender').textContent = this.getAttribute('data-gender') == 1 ? '男性' : (this.getAttribute('data-gender') == 2 ? '女性' : 'その他');
            document.getElementById('modal-email').textContent = this.getAttribute('data-email');
            document.getElementById('modal-tel').textContent = this.getAttribute('data-tel');
            document.getElementById('modal-address').textContent = this.getAttribute('data-address');
            document.getElementById('modal-building').textContent = this.getAttribute('data-building');
            document.getElementById('modal-category').textContent = this.getAttribute('data-category');
            document.getElementById('modal-detail').textContent = this.getAttribute('data-detail');
            document.getElementById('contactId').value = contactId;  // 削除用のIDをセット

            // モーダルを表示
            modal.style.display = 'flex';
        });
    });

    // モーダルの閉じるボタン
    closeModalButton.addEventListener('click', function () {
        modal.style.display = 'none'; // モーダルを非表示に
    });
});
