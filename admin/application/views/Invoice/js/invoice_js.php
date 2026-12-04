<script>
    $(document).ready(function(e) {

        $(document).on('change', '#m_inv_farmer', function() {
            let custaddress = $(this).find('option:selected').data('address');
            $('#m_farmer_address').val(custaddress);
        });

        total_calculate_fun();
        let incount = $('#rowunt').val();
        $(document).on('change', '#item_serch_inp', function() {

            let prodname = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-prodname')
            let prodid = $(this).val();
            let avlbal = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-avlbal')
            let unitname = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-unitname')
            let catname = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-catname')
            let prodgst = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-gst')
            let foc = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-foc')
            let tmc = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-tmc')
            let tlc = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-tlc')
            let zoc = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-zoc')
            let discom = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-discom')
            let price = $("#items_datalist option[value='" + $(this).val() + "']").attr('data-price')
            incount++

            addrow(incount, prodname, prodid, avlbal, unitname, catname, prodgst,price,foc,tmc,tlc,zoc,discom);
            $(this).val('');
        });

        $(document).on("keyup", '.checkqty', function() {
            var count = $(this).data('count');
            var qty_avail = $('#inv_item_batch' + count).data('avlqty');
            var batchId = $('#inv_item_batch' + count).val();

            var totalentQty = 0;
            $('input[name="inv_item_qty[]"]').each(function() {
                var rowCount = $(this).data('count');
                var rowBatchId = $('#inv_item_batch' + rowCount).val();
                if (rowBatchId == batchId) {
                    totalentQty += parseInt($('#inv_item_qty' + rowCount).val()) || 0;
                }
            });

            if (qty_avail < totalentQty) {
                swal('Quantity should be equal or less then ' + qty_avail, {
                    icon: "error",
                    timer: 5000,
                });
                $(this).val(0);
            }
        });

        $(document).on("keyup", '.calclss', function() {
            var count = $(this).data('count');
            calculate_function(count);
            total_calculate_fun();
        });
        $(document).on("keyup", '#m_inv_dispr', function() {
            discount_cal_fun();
        });
        // $(document).on("keyup", '#m_inv_amtpaid', function() {
        //     dueamt_cal_fun();
        // });

        $(document).on("click", '.removerow', function() {
            var count = $(this).data('count');
            $('#rowcot' + count).remove();
            total_calculate_fun();
        });


        $("form#frm-add-invoice").submit(function(e) {
            e.preventDefault();
            var clkbtn = $("#btn-add-invoice");
            clkbtn.prop('disabled', true);
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('Invoice/insert_invoice'); ?>",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "JSON",
                success: function(data) {
                    if (data.status == 'success') {
                        swal(data.message, {
                            icon: "success",
                            timer: 1000,
                        });
                        setTimeout(function() {
                            window.location = "<?php echo site_url('Invoice/invoice_list'); ?>";
                        }, 1000);
                    } else {
                        clkbtn.prop('disabled', false);
                        swal(data.message, {
                            icon: "error",
                            timer: 5000,
                        });
                    }
                },
                error: function(jqXHR, status, err) {
                    clkbtn.prop('disabled', false);
                    swal("Some Problem Occurred!! please try again", {
                        icon: "error",
                        timer: 2000,
                    });
                }
            });

        });


        $(document).on("click",'.delete-invoice', function() {
            var clkbtn = $(this);
            clkbtn.prop('disabled', true);
            var dlt_id = $(this).data('value');
            var dlt_type = $(this).data('dtype');

            swal({
                title: "Are you sure?",
                text: "Once deleted, you will not be able to recover this data!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {

                    $.ajax({
                        type: "POST",
                        url: "<?php echo site_url('Invoice/delete_invoice'); ?>",
                        data: {
                            delete_id: dlt_id,
                            delete_type: dlt_type
                        },
                        dataType: "JSON",
                        success: function(data) {
                            if (data.status == 'success') {
                                swal(data.message, {
                                    icon: "success",
                                    timer: 1000,
                                });
                                setTimeout(function() {
                                    location.reload();
                                }, 1000);
                            } else {
                                clkbtn.prop('disabled', false);
                                swal(data.message, {
                                    icon: "error",
                                    timer: 5000,
                                });
                            }
                        },
                        error: function(jqXHR, status, err) {
                            clkbtn.prop('disabled', false);
                            swal("Some Problem Occurred!! please try again", {
                                icon: "error",
                                timer: 2000,
                            });
                        }
                    });

                } else {
                    clkbtn.prop('disabled', false);
                    swal("Your Data is safe!", {
                        icon: "info",
                        timer: 2000,
                    });
                }
            });
        });

    });


    function addrow(x, prodname, prodid, avlbal, unitname, catname, prodgst,price,foc,tmc,tlc,zoc,discom) {

        $('#tableblock').append(` <tr id="rowcot${x}">
        <td id="rowcount${x}">${x}</td>
                                            <td id="item_name${x}">${prodname}</td>
                                            <td id="item_cate${x}">${catname}</td>
                                            <td id="item_unit${x}">${unitname}</td>
                                            <td>
                                            <input type="hidden" name="inv_item_id[]" id="inv_item_id${x}" value="">
                                            <input type="hidden" name="inv_item_product[]" id="inv_item_product${x}" value="${prodid}">
                                            <input type="number" id="inv_item_qty${x}" max="${avlbal}" min="1" name="inv_item_qty[]" class="prodqty checkqty calclss" data-count="${x}" style="width:80px" value="0">
                                            <input type="hidden" name="pre_item_qty[]" value="0"></td>
                                            <td><input type="number" id="inv_item_rate${x}" name="inv_item_rate[]" class="prodrate calclss " data-count="${x}" style="width:80px" value="${price}">
                                            <input type="hidden" id="inv_item_subtotal${x}" name="inv_item_subtotal[]" value="0" class="prodsubtotal">
                                            <input type="hidden" id="inv_item_taxamt${x}" name="inv_item_taxamt[]" value="0" class="prodtaxamt">
                                            <input type="hidden" id="inv_item_gst${x}" name="inv_item_gst[]" value="${prodgst}" class="prodgst">
                                            <input type="hidden" id="inv_item_foc${x}" name="inv_item_foc[]" value="${foc}">
                                            <input type="hidden" id="inv_item_tmc${x}" name="inv_item_tmc[]" value="${tmc}">
                                            <input type="hidden" id="inv_item_tlc${x}" name="inv_item_tlc[]" value="${tlc}">
                                            <input type="hidden" id="inv_item_zoc${x}" name="inv_item_zoc[]" value="${zoc}">
                                            <input type="hidden" id="inv_item_discom${x}" name="inv_item_discom[]" value="${discom}">
                                            <input type="hidden" id="inv_item_netamt${x}" name="inv_item_netamt[]" value="0" class="prodntotal"></td>
                                            <td id="item_pretaxamt${x}"></td>
                                            <td class="item_gst">${prodgst} %</td>
                                            <td id="item_netamt${x}"></td>
                                            <td>  <button type="button" class="btn btn-danger px-1 py-0 removerow" data-count="${x}" title="Delete"><i class="fa fa-trash"></i></button></td>
                                            </tr>`);
    }

    function calculate_function(count) {

        let rate = parseFloat($('#inv_item_rate' + count).val());
        let qty = parseInt($('#inv_item_qty' + count).val());
        let gstpr = parseFloat($('#inv_item_gst' + count).val());
        let subtotal = (rate * qty);
        let subamount = (subtotal / ((gstpr / 100) + 1));
        let gstamount = ((gstpr / 100) * subamount);
        $('#item_pretaxamt' + count).html(subamount.toFixed(2));
        $('#item_netamt' + count).html(subtotal.toFixed(2));

        $('#inv_item_subtotal' + count).val(subamount.toFixed(2));
        $('#inv_item_taxamt' + count).val(gstamount.toFixed(2));
        $('#inv_item_netamt' + count).val(subtotal.toFixed(2));
    }

    function total_calculate_fun() {
        var totalqty = 0;
        $('.prodqty').each(function(index) {
            totalqty += parseInt($(this).val());

        });

        var Tsubtotal = 0;
        $('.prodsubtotal').each(function(index) {
            Tsubtotal += parseFloat($(this).val());
        });

        var Taxtotal = 0;
        $('.prodtaxamt').each(function(index) {
            Taxtotal += parseFloat($(this).val());

        });


        var Tntotal = 0;
        $('.prodntotal').each(function(index) {
            Tntotal += parseFloat($(this).val());

        });

        $('#qty_total').html(totalqty);
        $('#Tsub_total').html(Tsubtotal);
        // $('#gst_total').html(Tgst);
        $('#grand_total').html(Tntotal);
        $('#m_inv_amount').val(Tsubtotal);
        $('#m_inv_taxamt').val(Taxtotal);
        $('#m_inv_totalamt').val(Tntotal);
        discount_cal_fun();
        // dueamt_cal_fun();
    }

    function discount_cal_fun() {
        let netamt = parseFloat($('#grand_total').html());
        let dispr = parseInt($('#m_inv_dispr').val());
        let disamt = ((dispr / 100) * netamt);
        let nettotal = (netamt - disamt);
        $('#m_inv_discount').val(disamt.toFixed(2));
        $('#m_inv_totalamt').val(nettotal.toFixed(2));

    }

    // function dueamt_cal_fun() {
    //     let totalamt = $('#m_inv_totalamt').val();
    //     let paidamt = $('#m_inv_amtpaid').val();
    //     $('#m_inv_dueamt').val(totalamt - paidamt);

    // }
</script>