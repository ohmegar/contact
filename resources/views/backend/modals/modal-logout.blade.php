<!-- Style ปรับแต่ง Modal ออกจากระบบ ให้เข้าชุดกับธีมสีเขียว วศ. -->
<style>
    #modal-logout .modal-content {
        border: none;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(6, 78, 59, 0.25);
        background-color: #ffffff;
    }

    #modal-logout .modal-header-emerald {
        background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
        color: #ffffff;
        padding: 16px 24px;
        border-bottom: 3px solid #34d399;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #modal-logout .modal-header-emerald .modal-title {
        font-size: 1.1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }

    #modal-logout .modal-header-emerald .close {
        color: #a7f3d0;
        opacity: 1;
        text-shadow: none;
        transition: color 0.2s ease;
    }

    #modal-logout .modal-header-emerald .close:hover {
        color: #ffffff;
    }

    .logout-icon-ring {
        width: 78px;
        height: 78px;
        margin: 0 auto 18px auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border: 3px solid #fecaca;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        box-shadow: 0 8px 20px rgba(220, 38, 38, 0.14);
    }

    .btn-logout-cancel {
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        border-radius: 50px;
        padding: 9px 26px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-logout-cancel:hover {
        background-color: #e2e8f0;
        color: #1e293b;
    }

    .btn-logout-confirm {
        background: linear-gradient(135deg, #059669 0%, #064e3b 100%);
        border: none;
        color: #ffffff;
        border-radius: 50px;
        padding: 9px 28px;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3);
        transition: all 0.25s ease;
    }

    .btn-logout-confirm:hover {
        background: #022c22;
        color: #ffffff;
        transform: translateY(-1px);
    }
</style>

<div class="modal fade" id="modal-logout" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="modalLogoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-emerald">
                <h4 class="modal-title" id="modalLogoutLabel">
                    <span class="badge badge-light text-success p-2 rounded-circle">
                        <i class="fas fa-power-off"></i>
                    </span>
                    <span>ข้อความแจ้งเตือน</span>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <form action="{{ route('keycloak.logout') }}" method="get">
                <div class="modal-body text-center px-4 pt-4 pb-3">
                    <div class="logout-icon-ring">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <h4 class="font-weight-bold text-dark mb-2">ต้องการออกจากระบบนี้ ใช่หรือไม่ ?</h4>
                    <p class="text-muted small mb-0">
                        หากออกจากระบบ ท่านจะต้องเข้าสู่ระบบใหม่อีกครั้งเพื่อจัดการข้อมูล
                    </p>
                </div>

                <div class="modal-footer border-0 bg-light justify-content-center py-3" style="gap: 12px;">
                    <button type="button" class="btn btn-logout-cancel" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> ไม่ใช่
                    </button>
                    <button type="submit" id="checkStatus" class="btn btn-logout-confirm">
                        <i class="fas fa-check mr-1"></i> ใช่, ออกจากระบบ
                    </button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
